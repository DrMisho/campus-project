<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\College;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicCollegeController extends Controller
{
    public function index(Request $request): View
    {
        $query = College::active()->with(['programs', 'media']);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->search($search);
        }

        if ($state = trim((string) $request->query('state', ''))) {
            $query->where('state', $state);
        }

        if ($stream = trim((string) $request->query('stream', ''))) {
            $query->whereJsonContains('streams', $stream);
        }

        if ($type = trim((string) $request->query('type', ''))) {
            $query->where('institution_type', $type);
        }

        if ($request->filled('max_budget') && is_numeric($request->query('max_budget'))) {
            $maxBudget = (int) $request->query('max_budget');
            $query->where(function (Builder $q) use ($maxBudget): void {
                $q->whereNull('annual_tuition_min_inr')
                    ->orWhere('annual_tuition_min_inr', '<=', $maxBudget);
            });
        }

        if ($request->boolean('verified_only')) {
            $query->verified();
        }

        $mapColleges = (clone $query)
            ->geoTagged()
            ->limit(250)
            ->get()
            ->map(fn (College $college): array => [
                'id' => $college->id,
                'slug' => $college->slug,
                'name' => $college->name,
                'state' => $college->state,
                'city' => $college->city ?? $college->district,
                'institution_type' => $college->institution_type,
                'tuition' => $college->formattedTuitionRange(),
                'is_verified' => $college->is_verified,
                'latitude' => (float) $college->latitude,
                'longitude' => (float) $college->longitude,
                'url' => route('colleges.show', $college->slug),
            ])
            ->values();

        $colleges = $query
            ->orderByDesc('is_verified')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $states = College::active()
            ->select('state')
            ->distinct()
            ->orderBy('state')
            ->pluck('state');

        $streams = ['Engineering', 'Management', 'Commerce', 'Arts', 'Computer Applications', 'Medical'];
        $institutionTypes = ['Government', 'Autonomous', 'Deemed', 'Private', 'Affiliated'];

        return view('public.colleges.index', compact(
            'colleges',
            'mapColleges',
            'states',
            'streams',
            'institutionTypes',
        ));
    }

    public function show(College $college): View
    {
        abort_unless($college->is_active, 404);

        $college->load(['programs', 'media']);

        $relatedColleges = College::active()
            ->where('id', '!=', $college->id)
            ->where('state', $college->state)
            ->with('media')
            ->orderByDesc('is_verified')
            ->limit(3)
            ->get();

        return view('public.colleges.show', compact('college', 'relatedColleges'));
    }
}
