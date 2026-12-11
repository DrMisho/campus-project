<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colleges', function (Blueprint $table) {
            $table->id();
            $table->string('external_aicte_id', 100)->nullable()->unique();
            $table->string('slug', 255)->unique();
            $table->string('name', 255)->index();
            $table->string('university_affiliation', 255)->nullable();
            $table->string('institution_type', 100)->default('Affiliated');
            $table->string('state', 120)->index();
            $table->string('district', 120)->nullable()->index();
            $table->string('city', 120)->nullable();
            $table->text('address')->nullable();
            $table->string('pincode', 15)->nullable();
            $table->decimal('latitude', 10, 7)->nullable()->index();
            $table->decimal('longitude', 10, 7)->nullable()->index();
            $table->string('website_url', 255)->nullable();
            $table->unsignedSmallInteger('established_year')->nullable();
            $table->unsignedInteger('annual_tuition_min_inr')->nullable();
            $table->unsignedInteger('annual_tuition_max_inr')->nullable();
            $table->unsignedInteger('hostel_fee_annual_inr')->nullable();
            $table->decimal('avg_placement_lpa', 5, 2)->nullable();
            $table->decimal('placement_rate_percent', 5, 2)->nullable();
            $table->json('streams')->nullable();
            $table->text('description')->nullable();
            $table->json('facilities_summary')->nullable();
            $table->boolean('is_verified')->default(false)->index();
            $table->enum('verification_status', ['unverified', 'pending_audit', 'audited'])->default('unverified');
            $table->timestamp('last_audited_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->enum('data_source', ['manual', 'aicte_api'])->default('manual');
            $table->timestamp('external_synced_at')->nullable();
            $table->json('raw_external_payload')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colleges');
    }
};
