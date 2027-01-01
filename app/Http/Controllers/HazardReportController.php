<?php

namespace App\Http\Controllers;

use App\Models\HazardReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class HazardReportController extends Controller
{
    public function create(): View
    {
        return view('hazards.create');
    }

    /**
     * Return approved hazards with public verification counts.
     * Individual responses are never exposed.
     */
    public function mapData(): JsonResponse
    {
        $userId = Auth::id();

        $hazards = HazardReport::query()
            ->where('status', 'approved')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->withCount([
                'verifications as confirmations_count' => function ($query) {
                    $query->where('response', 'confirm');
                },
                'verifications as disputes_count' => function ($query) {
                    $query->where('response', 'dispute');
                },
            ])
            ->when($userId, function ($query) use ($userId) {
                $query->with([
                    'verifications' => function ($verificationQuery) use ($userId) {
                        $verificationQuery->where('user_id', $userId)
                            ->select([
                                'id',
                                'hazard_report_id',
                                'response',
                            ]);
                    },
                ]);
            })
            ->select([
                'id',
                'user_id',
                'category',
                'description',
                'location_name',
                'latitude',
                'longitude',
                'created_at',
            ])
            ->latest()
            ->get()
            ->map(function ($hazard) use ($userId) {
                return [
                    'id' => $hazard->id,
                    'category' => $hazard->category,
                    'description' => $hazard->description,
                    'location_name' => $hazard->location_name,
                    'latitude' => $hazard->latitude,
                    'longitude' => $hazard->longitude,
                    'created_at' => $hazard->created_at,
                    'confirmations_count' => $hazard->confirmations_count,
                    'disputes_count' => $hazard->disputes_count,
                    'authenticated' => $userId !== null,
                    'is_owner' => $userId !== null
                        && (int) $hazard->user_id === (int) $userId,
                    'my_response' => $userId !== null
                        ? $hazard->verifications->first()?->response
                        : null,
                ];
            });

        return response()->json([
            'success' => true,
            'hazards' => $hazards,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'in:road_damage,landslide,flooding,road_blockage,accident,other',
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
            'location_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
                'required_with:longitude',
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
                'required_with:latitude',
            ],
            'media' => [
                'nullable',
                'array',
                'max:5',
            ],
            'media.*' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:5120',
            ],
        ]);

        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$storedFiles
            ) {
                $hazardReport = $request->user()
                    ->hazardReports()
                    ->create([
                        'category' => $validated['category'],
                        'description' => $validated['description'],
                        'location_name' => $validated['location_name'] ?? null,
                        'latitude' => $validated['latitude'] ?? null,
                        'longitude' => $validated['longitude'] ?? null,
                    ]);

                foreach ($request->file('media', []) as $file) {
                    $path = $file->store(
                        'hazard-reports/' . $hazardReport->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Unable to store an uploaded image.'
                        );
                    }

                    $storedFiles[] = $path;

                    $hazardReport->media()->create([
                        'file_path' => $path,
                        'original_filename' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'media' => 'The hazard report could not be saved. Please try again.',
                ]);
        }

        return redirect()
            ->route('hazards.create')
            ->with('success', 'Your hazard report has been submitted successfully.');
    }

    public function reverseGeocode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ]);

        $apiKey = config('services.locationiq.key');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'Location lookup is currently unavailable.',
            ], 503);
        }

        try {
            $response = Http::acceptJson()
                ->timeout(8)
                ->get('https://us1.locationiq.com/v1/reverse', [
                    'key' => $apiKey,
                    'lat' => $validated['latitude'],
                    'lon' => $validated['longitude'],
                    'format' => 'json',
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not identify this location. You can enter its name manually.',
                ], 502);
            }

            $locationName = $response->json('display_name');

            if (!is_string($locationName) || trim($locationName) === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'No readable location name was found. You can enter it manually.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'location_name' => $locationName,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Location lookup failed. Your GPS coordinates are still available.',
            ], 503);
        }
    }
}
