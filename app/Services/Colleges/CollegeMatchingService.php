<?php

namespace App\Services\Colleges;

use App\Models\College;
use App\Models\StudentProfile;
use Illuminate\Support\Collection;

class CollegeMatchingService
{
    private const EARTH_RADIUS_KM = 6371.0;

    /**
     * Related academic stream groupings for partial credit matching.
     *
     * @var array<string, list<string>>
     */
    private const RELATED_STREAMS = [
        'engineering' => ['computer applications', 'management'],
        'computer applications' => ['engineering', 'management'],
        'management' => ['commerce', 'arts'],
        'commerce' => ['management', 'arts'],
        'arts' => ['commerce', 'management'],
        'medical' => ['pharmacy'],
    ];

    /**
     * Compute exact great-circle distance in kilometers using the Haversine formula.
     */
    public function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return round(self::EARTH_RADIUS_KM * $c, 2);
    }

    /**
     * Pre-filter and rank active colleges for a student profile.
     *
     * @param  array<int, array{ai_personality_fit?: float|int, explanation?: string}>  $aiOverlays  Keyed by college_id (used when AI layer is wired)
     * @return Collection<int, array{
     *   college: College,
     *   overall_match_score: float,
     *   score_breakdown: array{budget_fit: float, stream_fit: float, location_fit: float, ai_personality_fit: float},
     *   distance_km: float|null,
     *   ai_match_explanation: string
     * }>
     */
    public function rankCollegesForStudent(
        ?StudentProfile $profile,
        int $limit = 10,
        array $aiOverlays = [],
    ): Collection {
        $candidates = $this->preFilterCandidates($profile);

        return $candidates
            ->map(function (College $college) use ($profile, $aiOverlays): array {
                $budgetFit = $this->scoreBudgetFit($college, $profile);
                $streamFit = $this->scoreStreamFit($college, $profile);
                $distanceKm = $this->resolveDistanceKm($college, $profile);
                $locationFit = $this->scoreLocationFit($college, $profile, $distanceKm);

                $overlay = $aiOverlays[$college->id] ?? [];
                $aiFit = isset($overlay['ai_personality_fit'])
                    ? (float) max(0, min(100, $overlay['ai_personality_fit']))
                    : 75.0;

                // Weighted formula from Spec 05.4: Budget 30%, Stream 25%, Location 20%, AI Diagnostic 25%
                $overall = round(
                    ($budgetFit * 0.30)
                    + ($streamFit * 0.25)
                    + ($locationFit * 0.20)
                    + ($aiFit * 0.25),
                    2,
                );

                $explanation = filled($overlay['explanation'] ?? null)
                    ? (string) $overlay['explanation']
                    : $this->buildDeterministicExplanation($college, $profile, $budgetFit, $distanceKm);

                return [
                    'college' => $college,
                    'overall_match_score' => $overall,
                    'score_breakdown' => [
                        'budget_fit' => round($budgetFit, 2),
                        'stream_fit' => round($streamFit, 2),
                        'location_fit' => round($locationFit, 2),
                        'ai_personality_fit' => round($aiFit, 2),
                    ],
                    'distance_km' => $distanceKm,
                    'ai_match_explanation' => $explanation,
                ];
            })
            ->sortByDesc('overall_match_score')
            ->values()
            ->take($limit);
    }

    /**
     * @return Collection<int, College>
     */
    private function preFilterCandidates(?StudentProfile $profile): Collection
    {
        $allActive = College::active()->with('programs')->get();

        if ($profile === null || $allActive->count() <= 10) {
            return $allActive;
        }

        $targetStream = mb_strtolower(trim((string) $profile->academic_stream));
        $preferredStates = collect($profile->preferred_states ?? [])
            ->map(fn ($s) => mb_strtolower(trim((string) $s)))
            ->filter()
            ->values()
            ->all();

        $strictMatches = $allActive->filter(function (College $college) use ($targetStream, $preferredStates): bool {
            $streamMatches = $targetStream === '' || $this->collegeMatchesStream($college, $targetStream);
            $stateMatches = empty($preferredStates) || in_array(mb_strtolower($college->state), $preferredStates, true);

            return $streamMatches && $stateMatches;
        });

        if ($strictMatches->count() >= 5) {
            return $strictMatches;
        }

        // Broaden to stream matches across India if preferred states had fewer than 5 results
        if ($targetStream !== '') {
            $streamOnly = $allActive->filter(fn (College $college) => $this->collegeMatchesStream($college, $targetStream));
            if ($streamOnly->count() >= 5) {
                return $streamOnly;
            }
        }

        return $allActive;
    }

    public function scoreBudgetFit(College $college, ?StudentProfile $profile): float
    {
        if ($profile === null || $profile->annual_budget_max_inr === null) {
            return 75.0;
        }

        if ($college->annual_tuition_min_inr === null) {
            return 70.0;
        }

        $maxBudget = (float) $profile->annual_budget_max_inr;
        $minTuition = (float) $college->annual_tuition_min_inr;

        if ($minTuition <= $maxBudget) {
            return 100.0;
        }

        $overageRatio = ($minTuition - $maxBudget) / max(1.0, $maxBudget);

        if ($overageRatio <= 0.25) {
            // Scaled penalty from 95 down to 55 across 0%–25% over budget
            return round(95.0 - ($overageRatio / 0.25) * 40.0, 2);
        }

        return 20.0;
    }

    public function scoreStreamFit(College $college, ?StudentProfile $profile): float
    {
        if ($profile === null || blank($profile->academic_stream)) {
            return 75.0;
        }

        $target = mb_strtolower(trim((string) $profile->academic_stream));

        if ($this->collegeMatchesStream($college, $target)) {
            return 100.0;
        }

        $related = self::RELATED_STREAMS[$target] ?? [];
        foreach ($related as $relatedStream) {
            if ($this->collegeMatchesStream($college, $relatedStream)) {
                return 75.0;
            }
        }

        return 40.0;
    }

    public function scoreLocationFit(College $college, ?StudentProfile $profile, ?float $distanceKm): float
    {
        if ($profile === null) {
            return 75.0;
        }

        $preferredStates = collect($profile->preferred_states ?? [])
            ->map(fn ($s) => mb_strtolower(trim((string) $s)))
            ->filter()
            ->values()
            ->all();

        $inPreferredState = ! empty($preferredStates)
            && in_array(mb_strtolower($college->state), $preferredStates, true);

        if ($inPreferredState) {
            return 100.0;
        }

        if ($profile->home_state !== null && strcasecmp($college->state, $profile->home_state) === 0) {
            return 95.0;
        }

        if ($distanceKm !== null) {
            return match (true) {
                $distanceKm <= 150 => 90.0,
                $distanceKm <= 450 => 78.0,
                $distanceKm <= 900 => 65.0,
                default => 50.0,
            };
        }

        return empty($preferredStates) ? 75.0 : 55.0;
    }

    private function resolveDistanceKm(College $college, ?StudentProfile $profile): ?float
    {
        if ($profile === null || ! $profile->hasHomeCoordinates() || ! $college->hasCoordinates()) {
            return null;
        }

        return $this->calculateDistanceKm(
            (float) $profile->home_latitude,
            (float) $profile->home_longitude,
            (float) $college->latitude,
            (float) $college->longitude,
        );
    }

    private function collegeMatchesStream(College $college, string $normalizedStream): bool
    {
        $collegeStreams = collect($college->streams ?? [])
            ->map(fn ($s) => mb_strtolower(trim((string) $s)));

        if ($collegeStreams->contains(fn (string $s) => $s === $normalizedStream || str_contains($s, $normalizedStream))) {
            return true;
        }

        return $college->programs->contains(function ($program) use ($normalizedStream): bool {
            $haystack = mb_strtolower(($program->stream ?? '') . ' ' . ($program->name ?? ''));

            return str_contains($haystack, $normalizedStream);
        });
    }

    private function buildDeterministicExplanation(
        College $college,
        ?StudentProfile $profile,
        float $budgetFit,
        ?float $distanceKm,
    ): string {
        $parts = [];

        if ($budgetFit >= 95) {
            $parts[] = "Tuition ({$college->formattedTuitionRange()}) fits comfortably within your annual budget";
        } elseif ($budgetFit >= 55) {
            $parts[] = "Tuition ({$college->formattedTuitionRange()}) is slightly above your stated budget ceiling";
        } else {
            $parts[] = "Tuition ({$college->formattedTuitionRange()}) exceeds your stated budget and may require scholarships or loans";
        }

        if ($distanceKm !== null && filled($profile?->home_city)) {
            $parts[] = sprintf('located %.0f km from %s in %s', $distanceKm, $profile->home_city, $college->state);
        } else {
            $parts[] = "located in {$college->state} ({$college->institution_type})";
        }

        if ($college->avg_placement_lpa !== null) {
            $parts[] = "reported average placement of ₹{$college->avg_placement_lpa} LPA";
        }

        return implode('; ', $parts) . '.';
    }
}
