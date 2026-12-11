<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCollegeRequest;
use App\Http\Requests\Admin\UpdateCollegeRequest;
use App\Models\College;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CollegeController extends Controller
{
    public function index(Request $request): View
    {
        $query = College::withCount('programs')->with('media');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->search($search);
        }

        if ($state = trim((string) $request->query('state', ''))) {
            $query->where('state', $state);
        }

        if ($type = trim((string) $request->query('institution_type', ''))) {
            $query->where('institution_type', $type);
        }

        if ($source = trim((string) $request->query('data_source', ''))) {
            $query->where('data_source', $source);
        }

        if ($verification = trim((string) $request->query('verification_status', ''))) {
            $query->where('verification_status', $verification);
        }

        if ($request->filled('is_active') && in_array($request->query('is_active'), ['0', '1'], true)) {
            $query->where('is_active', $request->query('is_active') === '1');
        }

        $colleges = $query->latest('id')->paginate(20)->withQueryString();
        $states = College::select('state')->distinct()->orderBy('state')->pluck('state');

        return view('admin.colleges.index', compact('colleges', 'states'));
    }

    public function create(): View
    {
        return view('admin.colleges.create', $this->formOptions());
    }

    public function store(StoreCollegeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $programs = $validated['programs'] ?? [];

        $collegeData = $this->extractCollegeAttributes($validated, $request);
        $collegeData['data_source'] = 'manual';

        $college = DB::transaction(function () use ($collegeData, $programs, $request): College {
            $college = College::create($collegeData);
            $this->syncPrograms($college, $programs);
            $this->handleMediaUploads($college, $request);

            return $college;
        });

        return redirect()
            ->route('admin.colleges.edit', $college)
            ->with('status', "College \"{$college->name}\" created successfully.");
    }

    public function show(College $college): View
    {
        $college->load(['programs', 'media']);

        return view('admin.colleges.show', compact('college'));
    }

    public function edit(College $college): View
    {
        $college->load(['programs', 'media']);

        return view('admin.colleges.edit', array_merge(
            ['college' => $college],
            $this->formOptions(),
        ));
    }

    public function update(UpdateCollegeRequest $request, College $college): RedirectResponse
    {
        $validated = $request->validated();
        $programs = $validated['programs'] ?? null;

        $collegeData = $this->extractCollegeAttributes($validated, $request);

        DB::transaction(function () use ($college, $collegeData, $programs, $request): void {
            $college->update($collegeData);

            if (is_array($programs)) {
                $this->syncPrograms($college, $programs);
            }

            $this->handleMediaUploads($college, $request);
        });

        return redirect()
            ->route('admin.colleges.edit', $college)
            ->with('status', "College \"{$college->name}\" updated successfully.");
    }

    public function destroy(College $college): RedirectResponse
    {
        $name = $college->name;
        $college->delete();

        return redirect()
            ->route('admin.colleges.index')
            ->with('status', "College \"{$name}\" archived successfully.");
    }

    public function destroyMedia(College $college, Media $media): RedirectResponse
    {
        abort_unless(
            $media->model_type === College::class && (int) $media->model_id === (int) $college->id,
            404,
        );

        $media->delete();

        return redirect()
            ->route('admin.colleges.edit', $college)
            ->with('status', 'Media image deleted successfully.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractCollegeAttributes(array $validated, Request $request): array
    {
        $attributes = collect($validated)
            ->except(['logo', 'campus_gallery', 'programs'])
            ->all();

        $attributes['is_verified'] = $request->boolean('is_verified');
        $attributes['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $attributes['verification_status'] = $validated['verification_status']
            ?? ($attributes['is_verified'] ? 'audited' : 'unverified');

        if ($attributes['verification_status'] === 'audited') {
            $attributes['last_audited_at'] = now();
        }

        return $attributes;
    }

    private function handleMediaUploads(College $college, Request $request): void
    {
        if ($request->hasFile('logo')) {
            $college->addMediaFromRequest('logo')->toMediaCollection('logo');
        }

        if ($request->hasFile('campus_gallery')) {
            foreach ($request->file('campus_gallery') as $file) {
                if ($file && $file->isValid()) {
                    $college->addMedia($file)->toMediaCollection('campus_gallery');
                }
            }
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $programs
     */
    private function syncPrograms(College $college, array $programs): void
    {
        $retainedIds = [];

        foreach ($programs as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $payload = [
                'name' => $name,
                'level' => strtoupper(trim((string) ($row['level'] ?? 'UNDER GRADUATE'))),
                'stream' => filled($row['stream'] ?? null) ? trim((string) $row['stream']) : null,
                'intake_capacity' => isset($row['intake_capacity']) && $row['intake_capacity'] !== '' ? (int) $row['intake_capacity'] : null,
                'annual_fee_inr' => isset($row['annual_fee_inr']) && $row['annual_fee_inr'] !== '' ? (int) $row['annual_fee_inr'] : null,
                'duration_years' => isset($row['duration_years']) && $row['duration_years'] !== '' ? (float) $row['duration_years'] : null,
            ];

            if (! empty($row['id'])) {
                $existing = $college->programs()->whereKey((int) $row['id'])->first();
                if ($existing) {
                    $existing->update($payload);
                    $retainedIds[] = $existing->id;

                    continue;
                }
            }

            $created = $college->programs()->create($payload);
            $retainedIds[] = $created->id;
        }

        $college->programs()->whereNotIn('id', $retainedIds)->delete();
    }

    /**
     * @return array<string, list<string>>
     */
    private function formOptions(): array
    {
        return [
            'institutionTypes' => ['Government', 'Autonomous', 'Deemed', 'Private', 'Affiliated'],
            'streamsList' => ['Engineering', 'Management', 'Commerce', 'Arts', 'Computer Applications', 'Medical', 'Pharmacy'],
            'verificationStatuses' => ['unverified', 'pending_audit', 'audited'],
            'indianStates' => [
                'Andhra Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Delhi', 'Goa', 'Gujarat',
                'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh',
                'Maharashtra', 'Odisha', 'Punjab', 'Rajasthan', 'Tamil Nadu', 'Telangana',
                'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
            ],
        ];
    }
}
