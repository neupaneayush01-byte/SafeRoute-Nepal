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
    public function index(Request $request): View
    {
        $reports = HazardReport::with(['user', 'media'])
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
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $request->user()->hazardReports()->create($validated);

        return redirect()
            ->route('admin.hazard-reports.index')
            ->with('success', 'Hazard report created successfully.');
    }

    public function show(HazardReport $hazardReport): View
    {
        $hazardReport->load([
            'user',
            'media',
            'verifications.user',
        ]);

        return view('admin.hazard-reports.show', compact('hazardReport'));
    }

    public function edit(HazardReport $hazardReport): View
    {
        return view('admin.hazard-reports.edit', compact('hazardReport'));
    }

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
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $hazardReport->update($validated);

        return redirect()
            ->route('admin.hazard-reports.show', $hazardReport)
            ->with('success', 'Hazard report updated successfully.');
    }

    public function destroy(
        Request $request,
        HazardReport $hazardReport
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $hazardReport, $validated) {
            $hazardReport->loadMissing(['user', 'media']);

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
        $deletionLogs = HazardReportDeletionLog::with([
            'deletedBy',
        ])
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
}
