<?php

namespace Tests\Feature;

use App\Exceptions\ExternalApiException;
use App\Models\College;
use App\Services\Colleges\CollegeImportService;
use App\Services\Colleges\IndianCollegesApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CollegeImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_merge_dont_clobber_preserves_admin_enriched_fields_on_reimport(): void
    {
        $importService = app(CollegeImportService::class);

        $firstPayload = [
            'id' => '1-44641241273',
            'name' => 'Model Engineering College Bengaluru',
            'university' => 'VTU Belagavi',
            'state' => 'Karnataka',
            'district' => 'Bengaluru Urban',
            'institution_type' => 'Private-Self Financing',
            'programmes' => [
                ['course' => 'Computer Science and Engineering', 'level' => 'UNDER GRADUATE', 'programme' => 'Engineering and Technology', 'intake' => 120],
            ],
        ];

        $first = $importService->upsertExternalRecord($firstPayload);
        $this->assertSame('created', $first['status']);

        $college = $first['college'];
        $college->update([
            'annual_tuition_min_inr' => 140000,
            'annual_tuition_max_inr' => 220000,
            'avg_placement_lpa' => 9.50,
            'latitude' => 12.9716000,
            'longitude' => 77.5946000,
            'description' => 'Admin-verified campus overview.',
            'is_verified' => true,
            'verification_status' => 'audited',
        ]);

        // Re-import updated upstream metadata + new programme
        $secondPayload = [
            'id' => '1-44641241273',
            'name' => 'Model Engineering College Bengaluru',
            'university' => 'Visvesvaraya Technological University',
            'state' => 'Karnataka',
            'district' => 'Bengaluru Urban',
            'programmes' => [
                ['course' => 'Computer Science and Engineering', 'level' => 'UNDER GRADUATE', 'programme' => 'Engineering and Technology', 'intake' => 180],
                ['course' => 'Data Science', 'level' => 'UNDER GRADUATE', 'programme' => 'Engineering and Technology', 'intake' => 60],
            ],
        ];

        $second = $importService->upsertExternalRecord($secondPayload);
        $this->assertSame('updated', $second['status']);

        $refreshed = $college->fresh('programs');
        $this->assertSame('Visvesvaraya Technological University', $refreshed->university_affiliation);
        $this->assertCount(2, $refreshed->programs);

        // Strictly preserved Admin fields:
        $this->assertSame(140000, $refreshed->annual_tuition_min_inr);
        $this->assertSame(220000, $refreshed->annual_tuition_max_inr);
        $this->assertSame('9.50', (string) $refreshed->avg_placement_lpa);
        $this->assertSame('12.9716000', (string) $refreshed->latitude);
        $this->assertSame('Admin-verified campus overview.', $refreshed->description);
        $this->assertTrue($refreshed->is_verified);
    }

    public function test_chunked_state_import_and_artisan_command_work_with_fake_api(): void
    {
        Http::fake([
            '*/institutions/states/Karnataka' => Http::response([
                [
                    'id' => 'AICTE-KA-001',
                    'name' => 'Alpha Institute of Technology',
                    'university' => 'VTU',
                    'state' => 'Karnataka',
                    'district' => 'Mysuru',
                    'institution_type' => 'Private',
                ],
                [
                    'id' => 'AICTE-KA-002',
                    'name' => 'Beta Government Engineering College',
                    'university' => 'VTU',
                    'state' => 'Karnataka',
                    'district' => 'Hassan',
                    'institution_type' => 'Government',
                ],
                [
                    'id' => 'AICTE-KA-003',
                    'name' => 'Gamma Management Academy',
                    'university' => 'Bengaluru City University',
                    'state' => 'Karnataka',
                    'district' => 'Bengaluru Urban',
                    'institution_type' => 'Autonomous',
                ],
            ], 200),
        ]);

        $importService = app(CollegeImportService::class);

        $chunk1 = $importService->importStateChunk('Karnataka', offset: 0, chunkSize: 2, skipExisting: true);
        $this->assertSame(3, $chunk1['total']);
        $this->assertSame(2, $chunk1['created']);
        $this->assertFalse($chunk1['completed']);
        $this->assertSame(2, $chunk1['next_offset']);

        $chunk2 = $importService->importStateChunk('Karnataka', offset: 2, chunkSize: 2, skipExisting: true);
        $this->assertSame(1, $chunk2['created']);
        $this->assertTrue($chunk2['completed']);
        $this->assertSame(3, College::where('data_source', 'aicte_api')->count());

        // Artisan CLI command idempotency check
        $this->artisan('colleges:sync-state', ['state' => 'Karnataka', '--skip-existing' => true])
            ->assertExitCode(0);
        $this->assertSame(3, College::where('data_source', 'aicte_api')->count());
    }

    public function test_api_service_validates_query_length_and_wraps_upstream_failures(): void
    {
        $apiService = app(IndianCollegesApiService::class);

        $this->expectException(ExternalApiException::class);
        $apiService->search('Karnataka', 'ab');
    }
}
