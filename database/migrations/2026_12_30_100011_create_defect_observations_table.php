<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('defect_observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_job_id')->constrained('inspection_jobs')->cascadeOnDelete();
            $table->foreignId('defect_category_id')->constrained('defect_categories')->cascadeOnDelete();
            $table->foreignId('media_asset_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('severity')->default('minor');
            $table->unsignedInteger('quantity')->default(1);
            $table->string('location_note')->nullable();
            $table->text('observation_notes');
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('defect_observations');
    }
};
