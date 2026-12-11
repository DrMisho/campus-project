<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCollegeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('colleges.edit');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $collegeId = $this->route('college')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'external_aicte_id' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('colleges', 'external_aicte_id')->ignore($collegeId),
            ],
            'university_affiliation' => ['nullable', 'string', 'max:255'],
            'institution_type' => ['required', 'string', Rule::in(['Government', 'Private', 'Autonomous', 'Affiliated', 'Deemed'])],
            'state' => ['required', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:2000'],
            'pincode' => ['nullable', 'string', 'max:15'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'website_url' => ['nullable', 'url:http,https', 'max:255'],
            'established_year' => ['nullable', 'integer', 'min:1750', 'max:' . date('Y')],
            'annual_tuition_min_inr' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'annual_tuition_max_inr' => ['nullable', 'integer', 'min:0', 'max:50000000', 'gte:annual_tuition_min_inr'],
            'hostel_fee_annual_inr' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'avg_placement_lpa' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'placement_rate_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'streams' => ['nullable', 'array'],
            'streams.*' => ['string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'facilities_summary' => ['nullable', 'array'],
            'facilities_summary.*' => ['boolean'],
            'is_verified' => ['nullable', 'boolean'],
            'verification_status' => ['nullable', 'string', Rule::in(['unverified', 'pending_audit', 'audited'])],
            'is_active' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'campus_gallery' => ['nullable', 'array', 'max:10'],
            'campus_gallery.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'programs' => ['nullable', 'array'],
            'programs.*.id' => ['nullable', 'integer'],
            'programs.*.name' => ['required_with:programs', 'string', 'max:255'],
            'programs.*.level' => ['nullable', 'string', 'max:100'],
            'programs.*.stream' => ['nullable', 'string', 'max:100'],
            'programs.*.intake_capacity' => ['nullable', 'integer', 'min:1', 'max:50000'],
            'programs.*.annual_fee_inr' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'programs.*.duration_years' => ['nullable', 'numeric', 'min:0.5', 'max:10'],
        ];
    }
}
