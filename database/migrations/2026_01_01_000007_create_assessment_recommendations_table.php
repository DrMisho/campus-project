<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('college_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rank_position');
            $table->decimal('overall_match_score', 5, 2);
            $table->json('score_breakdown');
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->text('ai_match_explanation');
            $table->timestamps();

            $table->unique(['assessment_session_id', 'college_id'], 'assess_rec_session_college_unique');
            $table->index(['assessment_session_id', 'rank_position'], 'assess_rec_session_rank_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_recommendations');
    }
};
