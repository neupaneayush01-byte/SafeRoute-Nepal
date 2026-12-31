<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class HazardReportController extends Controller
{
    /**
     * Display the hazard reporting form.
     */
    public function create(): View
    {
        return view('hazards.create');
    }

    /**
     * Validate and store a new hazard report.
     */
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
        ]);

        $request->user()->hazardReports()->create($validated);

        return redirect()
            ->route('hazards.create')
            ->with('success', 'Your hazard report has been submitted successfully.');
    }

    /**
     * Convert GPS coordinates into a readable location using LocationIQ.
     */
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
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Location lookup failed. Your GPS coordinates are still available.',
            ], 503);
        }
    }
}
