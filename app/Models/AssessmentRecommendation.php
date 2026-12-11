<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentRecommendation extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'assessment_session_id',
        'college_id',
        'rank_position',
        'overall_match_score',
        'score_breakdown',
        'distance_km',
        'ai_match_explanation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rank_position' => 'integer',
            'overall_match_score' => 'decimal:2',
            'score_breakdown' => 'array',
            'distance_km' => 'decimal:2',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AssessmentSession::class, 'assessment_session_id');
    }

    public function college(): BelongsTo
    {
        return $this->belongsTo(College::class);
    }
}
