<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Services\Colleges\CollegeMatchingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CollegeApiController extends Controller
{
    public function __construct(
        private readonly CollegeMatchingService $matchingService,
    ) {}

    public function index(Request $request): JsonResponse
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

        $perPage = max(1, min(50, (int) $request->query('per_page', 15)));
        $paginator = $query->orderByDesc('is_verified')->orderBy('name')->paginate($perPage);

        $originLat = is_numeric($request->query('lat')) ? (float) $request->query('lat') : null;
        $originLng = is_numeric($request->query('lng')) ? (float) $request->query('lng') : null;

        $items = $paginator->getCollection()->map(function (College $college) use ($originLat, $originLng): array {
            $distanceKm = null;
            if ($originLat !== null && $originLng !== null && $college->hasCoordinates()) {
                $distanceKm = $this->matchingService->calculateDistanceKm(
                    $originLat,
                    $originLng,
                    (float) $college->latitude,
                    (float) $college->longitude,
                );
            }

            return [
                'id' => $college->id,
                'external_aicte_id' => $college->external_aicte_id,
                'slug' => $college->slug,
                'name' => $college->name,
                'university_affiliation' => $college->university_affiliation,
                'institution_type' => $college->institution_type,
                'state' => $college->state,
                'district' => $college->district,
                'city' => $college->city,
                'latitude' => $college->latitude !== null ? (float) $college->latitude : null,
                'longitude' => $college->longitude !== null ? (float) $college->longitude : null,
                'distance_km' => $distanceKm,
                'annual_tuition_min_inr' => $college->annual_tuition_min_inr,
                'annual_tuition_max_inr' => $college->annual_tuition_max_inr,
                'formatted_tuition' => $college->formattedTuitionRange(),
                'avg_placement_lpa' => $college->avg_placement_lpa !== null ? (float) $college->avg_placement_lpa : null,
                'placement_rate_percent' => $college->placement_rate_percent !== null ? (float) $college->placement_rate_percent : null,
                'streams' => $college->streams ?? [],
                'is_verified' => $college->is_verified,
                'verification_status' => $college->verification_status,
                'logo_url' => $college->logoUrl(),
                'programs_count' => $college->programs->count(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Colleges retrieved successfully.',
            'data' => [
                'items' => $items,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ]);
    }

    public function show(College $college): JsonResponse
    {
        if (! $college->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'College not found.',
                'data' => null,
            ], 404);
        }

        $college->load(['programs', 'media']);

        $gallery = $college->getMedia('campus_gallery')->map(fn ($media): array => [
            'id' => $media->id,
            'thumb_url' => $media->getUrl('thumb'),
            'card_url' => $media->getUrl('card'),
            'original_url' => $media->getUrl(),
        ])->values();

        return response()->json([
            'success' => true,
            'message' => 'College details retrieved successfully.',
            'data' => [
                'id' => $college->id,
                'external_aicte_id' => $college->external_aicte_id,
                'slug' => $college->slug,
                'name' => $college->name,
                'university_affiliation' => $college->university_affiliation,
                'institution_type' => $college->institution_type,
                'state' => $college->state,
                'district' => $college->district,
                'city' => $college->city,
                'address' => $college->address,
                'pincode' => $college->pincode,
                'latitude' => $college->latitude !== null ? (float) $college->latitude : null,
                'longitude' => $college->longitude !== null ? (float) $college->longitude : null,
                'website_url' => $college->website_url,
                'established_year' => $college->established_year,
                'annual_tuition_min_inr' => $college->annual_tuition_min_inr,
                'annual_tuition_max_inr' => $college->annual_tuition_max_inr,
                'hostel_fee_annual_inr' => $college->hostel_fee_annual_inr,
                'formatted_tuition' => $college->formattedTuitionRange(),
                'avg_placement_lpa' => $college->avg_placement_lpa !== null ? (float) $college->avg_placement_lpa : null,
                'placement_rate_percent' => $college->placement_rate_percent !== null ? (float) $college->placement_rate_percent : null,
                'streams' => $college->streams ?? [],
                'description' => $college->description,
                'facilities_summary' => $college->facilities_summary ?? [],
                'is_verified' => $college->is_verified,
                'verification_status' => $college->verification_status,
                'logo_url' => $college->logoUrl(),
                'campus_gallery' => $gallery,
                'programs' => $college->programs->map(fn ($program): array => [
                    'id' => $program->id,
                    'name' => $program->name,
                    'level' => $program->level,
                    'stream' => $program->stream,
                    'intake_capacity' => $program->intake_capacity,
                    'annual_fee_inr' => $program->annual_fee_inr,
                    'duration_years' => $program->duration_years !== null ? (float) $program->duration_years : null,
                ])->values(),
            ],
        ]);
    }
}
