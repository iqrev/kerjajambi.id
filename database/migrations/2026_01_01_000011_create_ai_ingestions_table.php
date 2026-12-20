<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_ingestions', function (Blueprint $table) {
            $table->id();
            $table->string('input_type');
            $table->longText('original_text')->nullable();
            $table->string('original_file_path')->nullable();
            $table->string('source_url')->nullable();
            $table->string('source_hash', 64)->nullable()->index();
            $table->json('extracted_data')->nullable();
            $table->unsignedTinyInteger('scam_risk_score')->nullable();
            $table->string('scam_risk_level')->nullable();
            $table->text('scam_risk_notes')->nullable();
            $table->string('processing_status')->default('pending')->index();
            $table->foreignId('duplicate_job_id')->nullable()->constrained('jobs')->nullOnDelete();
            $table->foreignId('created_job_id')->nullable()->constrained('jobs')->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_ingestions');
    }
};
