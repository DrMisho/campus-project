<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_session_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('step_number');
            $table->string('category', 80);
            $table->text('question_text');
            $table->enum('question_type', ['single_choice', 'multi_choice', 'scale', 'short_text'])->default('single_choice');
            $table->json('options')->nullable();
            $table->text('ai_rationale')->nullable();
            $table->json('student_answer')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['assessment_session_id', 'step_number'], 'assess_q_session_step_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_questions');
    }
};
