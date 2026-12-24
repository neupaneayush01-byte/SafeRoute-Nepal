<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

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
     * Validate and store a new hazard report with optional media.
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
                // Create the hazard report.
                $hazardReport = $request->user()
                    ->hazardReports()
                    ->create([
                        'category' => $validated['category'],
                        'description' => $validated['description'],
                        'latitude' => $validated['latitude'],
                        'longitude' => $validated['longitude'],
                    ]);

                // Store uploaded images and their metadata.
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
            // Remove files if the database transaction fails.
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
}
