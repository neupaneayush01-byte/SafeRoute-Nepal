<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HazardReport;
use App\Models\HazardReportDeletionLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HazardReportManagementController extends Controller
{
    private const MODERATION_RADIUS_KM = 80.0;
    private const MAX_LOCATION_ACCURACY_METRES = 500.0;

    public function index(Request $request): View
    {
        $reports = HazardReport::with(['user', 'media', 'reviewer'])
            ->withCount([
                'verifications as confirmations_count' => fn ($query) =>
                    $query->where('response', 'confirm'),
                'verifications as disputes_count' => fn ($query) =>
                    $query->where('response', 'dispute'),
            ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location_name', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.hazard-reports.index', compact('reports'));
    }

    public function create(): View
    {
        return view('admin.hazard-reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => [
                'required',
                Rule::in([
                    'road_damage',
                    'landslide',
                    'flooding',
                    'road_blockage',
                    'accident',
                    'other',
                ]),
            ],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $request->user()->hazardReports()->create([
            ...$validated,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('admin.hazard-reports.index')
            ->with('success', 'Hazard report created successfully and placed in the pending queue.');
    }

    public function show(HazardReport $hazardReport): View
    {
        $hazardReport->load([
            'user',
            'reviewer',
            'media',
            'verifications.user',
        ]);

        return view('admin.hazard-reports.show', compact('hazardReport'));
    }

    public function edit(HazardReport $hazardReport): View
    {
        return view('admin.hazard-reports.edit', compact('hazardReport'));
    }

    /**
     * Editing report content never changes moderation status.
     * Status decisions must go through the GPS-checked decision action.
     */
    public function update(
        Request $request,
        HazardReport $hazardReport
    ): RedirectResponse {
        $validated = $request->validate([
            'category' => [
                'required',
                Rule::in([
                    'road_damage',
                    'landslide',
                    'flooding',
                    'road_blockage',
                    'accident',
                    'other',
                ]),
            ],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $hazardReport->update($validated);

        return redirect()
            ->route('admin.hazard-reports.show', $hazardReport)
            ->with('success', 'Hazard report details updated. Its moderation status was not changed.');
    }

    /**
     * Only a moderator (or super admin) physically near the reported
     * coordinates may approve or reject a pending report.
     */
    public function decide(
        Request $request,
        HazardReport $hazardReport
    ): RedirectResponse {
        $moderator = $request->user();

        abort_unless(
            $moderator->isSuperAdmin() || $moderator->hasRole('moderator'),
            403
        );

        if ((int) $hazardReport->user_id === (int) $moderator->id) {
            return back()->withErrors([
                'moderation' => 'You cannot approve or reject a hazard report that you submitted yourself.',
            ]);
        }

        if ($hazardReport->status !== 'pending') {
            return back()->withErrors([
                'moderation' => 'This report has already been reviewed. Only pending reports can receive a decision.',
            ]);
        }

        if ($hazardReport->latitude === null || $hazardReport->longitude === null) {
            return back()->withErrors([
                'moderation' => 'This report has no valid coordinates, so its location cannot be verified.',
            ]);
        }

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'reason' => [
                'nullable',
                'required_if:decision,rejected',
                'string',
                'min:5',
                'max:1000',
            ],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => [
                'required',
                'numeric',
                'gt:0',
                'max:' . self::MAX_LOCATION_ACCURACY_METRES,
            ],
        ]);

        $distanceKm = $this->distanceInKilometres(
            (float) $validated['latitude'],
            (float) $validated['longitude'],
            (float) $hazardReport->latitude,
            (float) $hazardReport->longitude
        );

        // Add GPS uncertainty to avoid accepting a location fix whose
        // possible error extends beyond the 80 km moderation boundary.
        $distanceWithAccuracyKm = $distanceKm
            + ((float) $validated['accuracy'] / 1000);

        if ($distanceWithAccuracyKm > self::MODERATION_RADIUS_KM) {
            return back()->withErrors([
                'moderation' => 'You must be within 80 km of the reported hazard to approve or reject it. Your measured distance is '
                    . number_format($distanceKm, 2) . ' km.',
            ]);
        }

        $reason = isset($validated['reason'])
            ? trim($validated['reason'])
            : null;

        $updated = DB::transaction(function () use (
            $hazardReport,
            $moderator,
            $validated,
            $reason,
            $distanceKm
        ) {
            $lockedReport = HazardReport::query()
                ->whereKey($hazardReport->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check inside the transaction to prevent two moderators
            // from deciding the same pending report concurrently.
            if ($lockedReport->status !== 'pending') {
                return false;
            }

            $lockedReport->forceFill([
                'status' => $validated['decision'],
                'reviewed_by' => $moderator->id,
                'reviewed_at' => now(),
                'review_reason' => $reason,
                'reviewer_latitude' => $validated['latitude'],
                'reviewer_longitude' => $validated['longitude'],
                'reviewer_distance_km' => round($distanceKm, 3),
            ])->save();

            return true;
        });

        if (!$updated) {
            return back()->withErrors([
                'moderation' => 'Another moderator has already reviewed this report. Please refresh the page.',
            ]);
        }

        $message = $validated['decision'] === 'approved'
            ? 'Hazard approved. It is now eligible to appear on the community map.'
            : 'Hazard rejected. It will not appear on the community map.';

        return redirect()
            ->route('admin.hazard-reports.show', $hazardReport)
            ->with('success', $message);
    }

    public function destroy(
        Request $request,
        HazardReport $hazardReport
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $hazardReport, $validated) {
            $hazardReport->loadMissing(['user', 'media', 'reviewer']);

            HazardReportDeletionLog::create([
                'hazard_report_id' => $hazardReport->id,
                'deleted_by' => $request->user()->id,
                'deleted_by_name' => $request->user()->name,
                'reason' => $validated['reason'],
                'deleted_at' => now(),
                'report_snapshot' => [
                    'category' => $hazardReport->category,
                    'description' => $hazardReport->description,
                    'location_name' => $hazardReport->location_name,
                    'latitude' => $hazardReport->latitude,
                    'longitude' => $hazardReport->longitude,
                    'status' => $hazardReport->status,
                    'reviewed_by' => $hazardReport->reviewed_by,
                    'reviewed_at' => $hazardReport->reviewed_at?->toDateTimeString(),
                    'review_reason' => $hazardReport->review_reason,
                    'reported_by' => $hazardReport->user?->name,
                    'reported_by_email' => $hazardReport->user?->email,
                    'created_at' => $hazardReport->created_at?->toDateTimeString(),
                    'media' => $hazardReport->media->map(fn ($media) => [
                        'file_path' => $media->file_path,
                        'original_filename' => $media->original_filename,
                    ])->values()->all(),
                ],
            ]);

            $hazardReport->delete();
        });

        return redirect()
            ->route('admin.hazard-reports.index')
            ->with('success', 'Hazard report deleted. The deletion has been recorded.');
    }

    public function deletionLogs(): View
    {
        $deletionLogs = HazardReportDeletionLog::with(['deletedBy'])
            ->latest('deleted_at')
            ->paginate(20);

        $reportIds = $deletionLogs->pluck('hazard_report_id')
            ->filter()
            ->unique()
            ->values();

        $deletedReportIds = HazardReport::onlyTrashed()
            ->whereIn('id', $reportIds)
            ->pluck('id')
            ->all();

        return view(
            'admin.hazard-reports.deletion-logs',
            compact('deletionLogs', 'deletedReportIds')
        );
    }

    public function restore(int $id): RedirectResponse
    {
        $hazardReport = HazardReport::onlyTrashed()->findOrFail($id);
        $hazardReport->restore();

        return redirect()
            ->route('admin.hazard-reports.deletion-logs')
            ->with('success', 'Hazard report restored successfully.');
    }

    private function distanceInKilometres(
        float $latitudeOne,
        float $longitudeOne,
        float $latitudeTwo,
        float $longitudeTwo
    ): float {
        $earthRadiusKm = 6371.0088;

        $latitudeDifference = deg2rad($latitudeTwo - $latitudeOne);
        $longitudeDifference = deg2rad($longitudeTwo - $longitudeOne);

        $a = sin($latitudeDifference / 2) ** 2
            + cos(deg2rad($latitudeOne))
            * cos(deg2rad($latitudeTwo))
            * sin($longitudeDifference / 2) ** 2;

        $centralAngle = 2 * atan2(
            sqrt($a),
            sqrt(max(0, 1 - $a))
        );

        return $earthRadiusKm * $centralAngle;
    }
}
