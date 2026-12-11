<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\CollegeProgram;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $allActiveColleges = College::active()
            ->with(['programs', 'media'])
            ->orderByDesc('is_verified')
            ->orderByDesc('avg_placement_lpa')
            ->get();

        $heroCollege = $allActiveColleges->first();

        $featuredColleges = $allActiveColleges->take(6);

        $stateCounts = $allActiveColleges
            ->groupBy('state')
            ->map(fn ($group, $state) => [
                'state' => $state,
                'count' => $group->count(),
            ])
            ->sortByDesc('count')
            ->values();

        $streamCounts = collect();
        foreach ($allActiveColleges as $college) {
            foreach ($college->streams ?? [] as $stream) {
                $streamCounts->put($stream, ($streamCounts->get($stream, 0)) + 1);
            }
        }
        $streamCounts = $streamCounts->sortDesc();

        $explorerColleges = $allActiveColleges->map(fn (College $college) => [
            'id' => $college->id,
            'name' => $college->name,
            'initials' => $college->initials(),
            'logo_url' => $college->logoUrl(),
            'slug' => $college->slug,
            'url' => route('colleges.show', $college->slug),
            'city' => $college->city ?? $college->district,
            'state' => $college->state,
            'institution_type' => $college->institution_type,
            'university_affiliation' => $college->university_affiliation,
            'is_verified' => (bool) $college->is_verified,
            'annual_tuition_min' => $college->annual_tuition_min_inr,
            'annual_tuition_max' => $college->annual_tuition_max_inr,
            'tuition_label' => $college->formattedTuitionRange(),
            'avg_placement_lpa' => $college->avg_placement_lpa ? (float) $college->avg_placement_lpa : null,
            'placement_rate' => $college->placement_rate_percent ? (float) $college->placement_rate_percent : null,
            'streams' => $college->streams ?? [],
            'programs_count' => $college->programs->count(),
            'has_coordinates' => $college->hasCoordinates(),
        ])->values();

        $mapMarkers = $allActiveColleges
            ->filter(fn (College $college) => $college->hasCoordinates())
            ->map(fn (College $college) => [
                'name' => $college->name,
                'city' => $college->city ?? $college->district,
                'state' => $college->state,
                'institution_type' => $college->institution_type,
                'tuition' => $college->formattedTuitionRange(),
                'placement' => $college->avg_placement_lpa ? '₹' . number_format((float) $college->avg_placement_lpa, 1) . ' LPA' : null,
                'latitude' => (float) $college->latitude,
                'longitude' => (float) $college->longitude,
                'url' => route('colleges.show', $college->slug),
            ])
            ->values();

        $stats = [
            'total_colleges' => $allActiveColleges->count(),
            'verified_colleges' => $allActiveColleges->where('is_verified', true)->count(),
            'geotagged_colleges' => $mapMarkers->count(),
            'states_covered' => $stateCounts->count(),
            'total_programs' => CollegeProgram::count(),
        ];

        return view('public.landing', compact(
            'heroCollege',
            'featuredColleges',
            'explorerColleges',
            'stateCounts',
            'streamCounts',
            'mapMarkers',
            'stats'
        ));
    }
}
