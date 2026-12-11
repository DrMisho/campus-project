<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class AssessmentSession extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'status',
        'target_questions_count',
        'current_step',
        'ai_provider_used',
        'ai_model_used',
        'student_context_snapshot',
        'ai_diagnostic_summary',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_questions_count' => 'integer',
            'current_step' => 'integer',
            'student_context_snapshot' => 'array',
            'ai_diagnostic_summary' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AssessmentSession $session): void {
            if (blank($session->uuid)) {
                $session->uuid = (string) Str::uuid();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class)->orderBy('step_number');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(AssessmentRecommendation::class)->orderBy('rank_position');
    }

    public function currentQuestion(): ?AssessmentQuestion
    {
        return $this->questions()
            ->whereNull('answered_at')
            ->orderBy('step_number')
            ->first();
    }

    public function answeredCount(): int
    {
        return $this->questions()->whereNotNull('answered_at')->count();
    }

    public function progressPercentage(): int
    {
        $total = max(1, (int) $this->target_questions_count);
        $answered = $this->answeredCount();

        return (int) min(100, round(($answered / $total) * 100));
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }
}
