<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\ExternalApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportCollegesRequest;
use App\Models\College;
use App\Services\Colleges\CollegeImportService;
use App\Services\Colleges\IndianCollegesApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollegeImportController extends Controller
{
    public function __construct(
        private readonly IndianCollegesApiService $apiService,
        private readonly CollegeImportService $importService,
    ) {}

    public function index(): View
    {
        $states = [];
        $apiError = null;

        try {
            $states = $this->apiService->getStates();
        } catch (ExternalApiException $e) {
            $apiError = $e->getMessage();
        }

        $stats = [
            'local_total' => College::count(),
            'aicte_imported' => College::where('data_source', 'aicte_api')->count(),
            'manual_entries' => College::where('data_source', 'manual')->count(),
        ];

        return view('admin.colleges.import', compact('states', 'apiError', 'stats'));
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'state' => ['required', 'string', 'max:120'],
            'q' => ['required', 'string', 'min:3', 'max:120'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        try {
            $payload = $this->apiService->search(
                $validated['state'],
                $validated['q'],
                (int) ($validated['page'] ?? 1),
                (int) ($validated['limit'] ?? 20),
            );
        } catch (ExternalApiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ], 502);
        }

        $ids = collect($payload['results'])
            ->map(fn ($row) => (string) ($row['id'] ?? $row['aicte_id'] ?? ''))
            ->filter()
            ->values()
            ->all();

        $existingIds = empty($ids)
            ? []
            : College::whereIn('external_aicte_id', $ids)
                ->pluck('external_aicte_id')
                ->flip()
                ->all();

        $annotatedResults = collect($payload['results'])->map(function (array $row) use ($existingIds): array {
            $id = (string) ($row['id'] ?? $row['aicte_id'] ?? '');
            $row['id'] = $id;
            $row['already_imported'] = $id !== '' && isset($existingIds[$id]);

            return $row;
        })->values()->all();

        $payload['results'] = $annotatedResults;

        return response()->json([
            'success' => true,
            'message' => 'External institutions retrieved.',
            'data' => $payload,
        ]);
    }

    public function importSelected(ImportCollegesRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $fallbacks = [];
        foreach ($validated['items'] ?? [] as $item) {
            if (is_array($item) && filled($item['id'] ?? null)) {
                $fallbacks[(string) $item['id']] = $item;
            }
        }

        $summary = $this->importService->importSelected(
            state: $validated['state'],
            aicteIds: $validated['aicte_ids'],
            skipExisting: $request->boolean('skip_existing', false),
            fallbackSummaries: $fallbacks,
        );

        return response()->json([
            'success' => true,
            'message' => sprintf(
                'Import completed: %d created, %d updated, %d skipped, %d failed.',
                $summary['created'],
                $summary['updated'],
                $summary['skipped'],
                $summary['failed'],
            ),
            'data' => $summary,
        ]);
    }

    public function importStateChunk(ImportCollegesRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $progress = $this->importService->importStateChunk(
                state: $validated['state'],
                offset: (int) ($validated['offset'] ?? 0),
                chunkSize: (int) ($validated['chunk_size'] ?? 100),
                skipExisting: $request->boolean('skip_existing', true),
            );
        } catch (ExternalApiException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ], 502);
        }

        return response()->json([
            'success' => true,
            'message' => $progress['completed']
                ? "Completed importing colleges for {$progress['state']}."
                : "Processed {$progress['next_offset']} of {$progress['total']} colleges for {$progress['state']}.",
            'data' => $progress,
        ]);
    }
}
