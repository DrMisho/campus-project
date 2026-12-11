<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('current_education_level', 100)->nullable();
            $table->string('academic_stream', 100)->nullable();
            $table->decimal('academic_percentage', 5, 2)->nullable();
            $table->json('entrance_exams')->nullable();
            $table->unsignedInteger('annual_budget_min_inr')->nullable();
            $table->unsignedInteger('annual_budget_max_inr')->nullable();
            $table->json('preferred_states')->nullable();
            $table->string('home_city', 120)->nullable();
            $table->string('home_state', 120)->nullable();
            $table->decimal('home_latitude', 10, 7)->nullable();
            $table->decimal('home_longitude', 10, 7)->nullable();
            $table->json('career_interests')->nullable();
            $table->json('skill_tags')->nullable();
            $table->unsignedSmallInteger('expected_graduation_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
