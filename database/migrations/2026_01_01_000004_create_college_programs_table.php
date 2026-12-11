<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('college_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_id')->constrained()->cascadeOnDelete();
            $table->string('name', 255);
            $table->string('level', 100)->default('UNDER GRADUATE');
            $table->string('stream', 100)->nullable();
            $table->unsignedInteger('intake_capacity')->nullable();
            $table->unsignedInteger('annual_fee_inr')->nullable();
            $table->decimal('duration_years', 3, 1)->nullable();
            $table->timestamps();

            $table->index(['college_id', 'level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('college_programs');
    }
};
