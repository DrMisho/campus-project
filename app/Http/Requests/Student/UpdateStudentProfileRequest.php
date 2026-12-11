<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('student');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
            'current_education_level' => ['nullable', 'string', 'max:100'],
            'academic_stream' => ['nullable', 'string', 'max:100'],
            'academic_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'entrance_exams' => ['nullable', 'array', 'max:10'],
            'entrance_exams.*.name' => ['required_with:entrance_exams', 'string', 'max:100'],
            'entrance_exams.*.score' => ['nullable', 'string', 'max:100'],
            'annual_budget_min_inr' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'annual_budget_max_inr' => ['nullable', 'integer', 'min:0', 'max:50000000', 'gte:annual_budget_min_inr'],
            'preferred_states' => ['nullable', 'array', 'max:15'],
            'preferred_states.*' => ['string', 'max:120'],
            'home_city' => ['nullable', 'string', 'max:120'],
            'home_state' => ['nullable', 'string', 'max:120'],
            'home_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'home_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'career_interests' => ['nullable', 'array', 'max:15'],
            'career_interests.*' => ['string', 'max:100'],
            'skill_tags' => ['nullable', 'array', 'max:20'],
            'skill_tags.*' => ['string', 'max:100'],
            'expected_graduation_year' => ['nullable', 'integer', 'min:' . date('Y'), 'max:' . ((int) date('Y') + 12)],
        ];
    }
}
