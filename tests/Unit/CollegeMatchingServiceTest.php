<?php

namespace Tests\Unit;

use App\Models\College;
use App\Models\StudentProfile;
use App\Services\Colleges\CollegeMatchingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollegeMatchingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_haversine_distance_is_accurate(): void
    {
        $service = new CollegeMatchingService;

        // Identical coordinates -> 0 km
        $this->assertSame(0.0, $service->calculateDistanceKm(12.9716, 77.5946, 12.9716, 77.5946));

        // Bengaluru to Chennai (~290 km straight line)
        $distance = $service->calculateDistanceKm(12.9716, 77.5946, 13.0827, 80.2707);
        $this->assertGreaterThan(280.0, $distance);
        $this->assertLessThan(305.0, $distance);
    }

    public function test_budget_scoring_handles_within_slight_overage_and_over_budget(): void
    {
        $service = new CollegeMatchingService;
        $profile = new StudentProfile(['annual_budget_max_inr' => 200000]);

        $affordable = new College(['annual_tuition_min_inr' => 150000]);
        $slightlyOver = new College(['annual_tuition_min_inr' => 225000]); // +12.5%
        $wayOver = new College(['annual_tuition_min_inr' => 450000]);
        $unknown = new College(['annual_tuition_min_inr' => null]);

        $this->assertSame(100.0, $service->scoreBudgetFit($affordable, $profile));
        $this->assertSame(75.0, $service->scoreBudgetFit($slightlyOver, $profile));
        $this->assertSame(20.0, $service->scoreBudgetFit($wayOver, $profile));
        $this->assertSame(70.0, $service->scoreBudgetFit($unknown, $profile));
    }

    public function test_rank_colleges_for_demo_student_computes_weighted_scores_and_distances(): void
    {
        $this->seed(DatabaseSeeder::class);

        $profile = StudentProfile::firstOrFail();
        $service = new CollegeMatchingService;

        $ranked = $service->rankCollegesForStudent($profile, limit: 8);

        $this->assertCount(8, $ranked);
        $top = $ranked->first();

        $this->assertGreaterThanOrEqual(85.0, $top['overall_match_score']);
        $this->assertArrayHasKey('budget_fit', $top['score_breakdown']);
        $this->assertArrayHasKey('stream_fit', $top['score_breakdown']);
        $this->assertArrayHasKey('location_fit', $top['score_breakdown']);
        $this->assertArrayHasKey('ai_personality_fit', $top['score_breakdown']);
        $this->assertNotNull($top['distance_km']);
        $this->assertNotEmpty($top['ai_match_explanation']);
    }
}
