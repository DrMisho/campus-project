<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'current_education_level',
        'academic_stream',
        'academic_percentage',
        'entrance_exams',
        'annual_budget_min_inr',
        'annual_budget_max_inr',
        'preferred_states',
        'home_city',
        'home_state',
        'home_latitude',
        'home_longitude',
        'career_interests',
        'skill_tags',
        'expected_graduation_year',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'academic_percentage' => 'decimal:2',
            'entrance_exams' => 'array',
            'annual_budget_min_inr' => 'integer',
            'annual_budget_max_inr' => 'integer',
            'preferred_states' => 'array',
            'home_latitude' => 'decimal:7',
            'home_longitude' => 'decimal:7',
            'career_interests' => 'array',
            'skill_tags' => 'array',
            'expected_graduation_year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasHomeCoordinates(): bool
    {
        return $this->home_latitude !== null && $this->home_longitude !== null;
    }

    public function completionPercentage(): int
    {
        $checks = [
            filled($this->current_education_level),
            filled($this->academic_stream),
            $this->academic_percentage !== null,
            $this->annual_budget_max_inr !== null,
            ! empty($this->preferred_states),
            filled($this->home_city),
            filled($this->home_state),
            $this->hasHomeCoordinates(),
            ! empty($this->career_interests),
            ! empty($this->entrance_exams),
        ];

        $completed = count(array_filter($checks));

        return (int) round(($completed / count($checks)) * 100);
    }

    /**
     * Build a structured snapshot of this profile for AI assessment sessions.
     *
     * @return array<string, mixed>
     */
    public function toAssessmentContext(): array
    {
        return [
            'current_education_level' => $this->current_education_level,
            'academic_stream' => $this->academic_stream,
            'academic_percentage' => $this->academic_percentage !== null ? (float) $this->academic_percentage : null,
            'entrance_exams' => $this->entrance_exams ?? [],
            'annual_budget_min_inr' => $this->annual_budget_min_inr,
            'annual_budget_max_inr' => $this->annual_budget_max_inr,
            'preferred_states' => $this->preferred_states ?? [],
            'home_city' => $this->home_city,
            'home_state' => $this->home_state,
            'home_latitude' => $this->home_latitude !== null ? (float) $this->home_latitude : null,
            'home_longitude' => $this->home_longitude !== null ? (float) $this->home_longitude : null,
            'career_interests' => $this->career_interests ?? [],
            'skill_tags' => $this->skill_tags ?? [],
            'expected_graduation_year' => $this->expected_graduation_year,
        ];
    }
}
