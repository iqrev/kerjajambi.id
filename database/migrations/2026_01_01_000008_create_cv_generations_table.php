<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_generations', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code')->unique();
            $table->foreignId('job_id')->nullable()->constrained('jobs')->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->string('input_mode')->default('upload');
            $table->string('original_file_path')->nullable();
            $table->longText('manual_input_payload')->nullable();
            $table->string('output_file_path')->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('payment_status')->default('pending')->index();
            $table->string('processing_status')->default('waiting_payment')->index();
            $table->string('ai_provider')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('privacy_consent_at');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('download_expires_at')->nullable();
            $table->timestamp('data_expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_generations');
    }
};
