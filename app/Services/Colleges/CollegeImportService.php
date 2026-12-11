<?php

namespace App\Services\Colleges;

use App\Models\College;
use Illuminate\Support\Facades\DB;

class CollegeImportService
{
    public function __construct(
        private readonly IndianCollegesApiService $apiService,
    ) {}

    /**
     * Upsert a single external AICTE record safely while preserving any locally enriched Admin fields.
     *
     * @param  array<string, mixed>  $record
     * @return array{college: College, status: 'created'|'updated'|'skipped'}
     */
    public function upsertExternalRecord(array $record, bool $skipExisting = false): array
    {
        $aicteId = trim((string) ($record['id'] ?? $record['aicte_id'] ?? ''));
        $name = trim((string) ($record['name'] ?? $record['institution_name'] ?? ''));
        $state = trim((string) ($record['state'] ?? ''));
        $district = $this->nullableString($record['district'] ?? null);
        $university = $this->nullableString($record['university'] ?? $record['university_affiliation'] ?? null);
        $address = $this->nullableString($record['address'] ?? null);
        $institutionType = $this->normalizeInstitutionType($record['institution_type'] ?? $record['type'] ?? null);

        if ($name === '' || $state === '') {
            throw new \InvalidArgumentException('External college record is missing required name or state.');
        }

        $existing = $aicteId !== ''
            ? College::withTrashed()->where('external_aicte_id', $aicteId)->first()
            : null;

        if ($existing !== null && $skipExisting) {
            return [
                'college' => $existing,
                'status' => 'skipped',
            ];
        }

        $programmes = $this->extractProgrammes($record);
        $derivedStreams = $this->deriveStreamsFromProgrammes($programmes);

        return DB::transaction(function () use (
            $existing,
            $aicteId,
            $name,
            $state,
            $district,
            $university,
            $address,
            $institutionType,
            $programmes,
            $derivedStreams,
            $record,
        ): array {
            if ($existing !== null) {
                // Merge-Don't-Clobber: preserve Admin-enriched tuition, placements, coordinates, description, verification, and media.
                $existing->fill([
                    'university_affiliation' => $university ?? $existing->university_affiliation,
                    'district' => $district ?? $existing->district,
                    'address' => $existing->address ?: $address,
                    'streams' => ! empty($existing->streams) ? $existing->streams : ($derivedStreams ?: null),
                    'external_synced_at' => now(),
                    'raw_external_payload' => $record,
                ]);

                if ($existing->trashed()) {
                    $existing->restore();
                }

                $existing->save();
                $this->syncPrograms($existing, $programmes);

                return [
                    'college' => $existing,
                    'status' => 'updated',
                ];
            }

            $college = College::create([
                'external_aicte_id' => $aicteId !== '' ? $aicteId : null,
                'slug' => College::generateUniqueSlug($name, $district),
                'name' => $name,
                'university_affiliation' => $university,
                'institution_type' => $institutionType,
                'state' => $state,
                'district' => $district,
                'city' => $this->nullableString($record['city'] ?? null) ?? $district,
                'address' => $address,
                'pincode' => $this->nullableString($record['pincode'] ?? null),
                'streams' => $derivedStreams ?: null,
                'is_verified' => false,
                'verification_status' => 'unverified',
                'is_active' => true,
                'data_source' => 'aicte_api',
                'external_synced_at' => now(),
                'raw_external_payload' => $record,
            ]);

            $this->syncPrograms($college, $programmes);

            return [
                'college' => $college,
                'status' => 'created',
            ];
        });
    }

    /**
     * Import selected AICTE IDs from a state, fetching detailed course/programme records per college.
     *
     * @param  list<string>  $aicteIds
     * @param  array<string, array<string, mixed>>  $fallbackSummaries
     * @return array{created: int, updated: int, skipped: int, failed: int, errors: list<string>}
     */
    public function importSelected(
        string $state,
        array $aicteIds,
        bool $skipExisting = false,
        array $fallbackSummaries = [],
    ): array {
        $summary = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        foreach ($aicteIds as $aicteId) {
            $aicteId = trim((string) $aicteId);
            if ($aicteId === '') {
                continue;
            }

            try {
                $detail = $this->apiService->getInstitutionDetails($state, $aicteId);
                $record = $detail ?? ($fallbackSummaries[$aicteId] ?? null);

                if ($record === null) {
                    $summary['failed']++;
                    $summary['errors'][] = "Institution {$aicteId} was not found in upstream API.";

                    continue;
                }

                $record['id'] = $record['id'] ?? $record['aicte_id'] ?? $aicteId;
                $record['state'] = $record['state'] ?? $state;

                $result = $this->upsertExternalRecord($record, $skipExisting);
                $summary[$result['status']]++;
            } catch (\Throwable $e) {
                $summary['failed']++;
                $summary['errors'][] = "AICTE {$aicteId}: {$e->getMessage()}";
            }
        }

        return $summary;
    }

    /**
     * Process a single shared-hosting-safe chunk of a state's external institutions.
     *
     * @return array{
     *   state: string,
     *   total: int,
     *   offset: int,
     *   processed: int,
     *   next_offset: int,
     *   completed: bool,
     *   created: int,
     *   updated: int,
     *   skipped: int,
     *   failed: int
     * }
     */
    public function importStateChunk(
        string $state,
        int $offset = 0,
        int $chunkSize = 100,
        bool $skipExisting = true,
    ): array {
        $offset = max(0, $offset);
        $chunkSize = max(1, min(100, $chunkSize));

        $allRecords = $this->apiService->getByState($state);
        $total = count($allRecords);
        $slice = array_slice($allRecords, $offset, $chunkSize);

        $stats = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'failed' => 0,
        ];

        foreach ($slice as $record) {
            if (! is_array($record)) {
                $stats['failed']++;

                continue;
            }

            $record['state'] = $record['state'] ?? $state;

            try {
                $result = $this->upsertExternalRecord($record, $skipExisting);
                $stats[$result['status']]++;
            } catch (\Throwable) {
                $stats['failed']++;
            }
        }

        $processed = count($slice);
        $nextOffset = $offset + $processed;

        return [
            'state' => $state,
            'total' => $total,
            'offset' => $offset,
            'processed' => $processed,
            'next_offset' => $nextOffset,
            'completed' => $nextOffset >= $total || $processed === 0,
            ...$stats,
        ];
    }

    /**
     * @param  array<string, mixed>  $record
     * @return list<array<string, mixed>>
     */
    private function extractProgrammes(array $record): array
    {
        $raw = $record['programmes'] ?? $record['courses'] ?? $record['programs'] ?? [];

        if (! is_array($raw)) {
            return [];
        }

        $normalized = [];
        foreach ($raw as $item) {
            if (is_string($item) && trim($item) !== '') {
                $normalized[] = [
                    'name' => trim($item),
                    'level' => 'UNDER GRADUATE',
                    'stream' => null,
                    'intake_capacity' => null,
                ];
            } elseif (is_array($item)) {
                $courseName = trim((string) ($item['course'] ?? $item['name'] ?? $item['programme'] ?? ''));
                if ($courseName === '') {
                    continue;
                }

                $intake = $item['intake'] ?? $item['intake_capacity'] ?? null;

                $normalized[] = [
                    'name' => $courseName,
                    'level' => strtoupper(trim((string) ($item['level'] ?? 'UNDER GRADUATE'))),
                    'stream' => $this->nullableString($item['programme'] ?? $item['stream'] ?? $item['discipline'] ?? null),
                    'intake_capacity' => is_numeric($intake) ? (int) $intake : null,
                ];
            }
        }

        return $normalized;
    }

    /**
     * @param  list<array<string, mixed>>  $programmes
     */
    private function syncPrograms(College $college, array $programmes): void
    {
        foreach ($programmes as $program) {
            $college->programs()->updateOrCreate(
                [
                    'name' => $program['name'],
                    'level' => $program['level'],
                ],
                [
                    'stream' => $program['stream'],
                    'intake_capacity' => $program['intake_capacity'],
                ],
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $programmes
     * @return list<string>
     */
    private function deriveStreamsFromProgrammes(array $programmes): array
    {
        $streams = [];

        foreach ($programmes as $program) {
            $haystack = mb_strtolower(($program['stream'] ?? '') . ' ' . ($program['name'] ?? ''));

            if (str_contains($haystack, 'engineer') || str_contains($haystack, 'technology') || str_contains($haystack, 'b.tech')) {
                $streams[] = 'Engineering';
            }
            if (str_contains($haystack, 'management') || str_contains($haystack, 'mba') || str_contains($haystack, 'bba')) {
                $streams[] = 'Management';
            }
            if (str_contains($haystack, 'computer application') || str_contains($haystack, 'mca') || str_contains($haystack, 'bca')) {
                $streams[] = 'Computer Applications';
            }
            if (str_contains($haystack, 'pharmacy') || str_contains($haystack, 'medical')) {
                $streams[] = 'Medical';
            }
            if (str_contains($haystack, 'commerce') || str_contains($haystack, 'b.com')) {
                $streams[] = 'Commerce';
            }
            if (str_contains($haystack, 'arts') || str_contains($haystack, 'architecture') || str_contains($haystack, 'design')) {
                $streams[] = 'Arts';
            }
        }

        return array_values(array_unique($streams));
    }

    private function normalizeInstitutionType(mixed $raw): string
    {
        $value = mb_strtolower(trim((string) $raw));

        return match (true) {
            str_contains($value, 'govt') || str_contains($value, 'government') || str_contains($value, 'central') || str_contains($value, 'state') => 'Government',
            str_contains($value, 'autonomous') => 'Autonomous',
            str_contains($value, 'deemed') => 'Deemed',
            str_contains($value, 'private') || str_contains($value, 'unaided') => 'Private',
            default => 'Affiliated',
        };
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
