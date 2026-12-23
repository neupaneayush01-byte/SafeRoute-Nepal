<?php

namespace App\Http\Controllers;

use App\Models\HazardReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $request->user()->hazardReports()->create($validated);

        return redirect()
            ->route('hazards.create')
            ->with('success', 'Your hazard report has been submitted successfully.');
    }
}
