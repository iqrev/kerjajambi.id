<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('job_categories')->restrictOnDelete();
            $table->foreignId('district_id')->constrained('districts')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->longText('responsibilities')->nullable();
            $table->longText('requirements')->nullable();
            $table->string('education')->nullable();
            $table->string('job_type');
            $table->string('work_system')->default('onsite');
            $table->string('working_hours')->nullable();
            $table->unsignedBigInteger('salary_min')->nullable();
            $table->unsignedBigInteger('salary_max')->nullable();
            $table->boolean('salary_disclosed')->default(false);
            $table->text('address')->nullable();
            $table->unsignedSmallInteger('vacancies')->default(1);
            $table->string('apply_method');
            $table->string('apply_contact')->nullable();
            $table->string('apply_url')->nullable();
            $table->text('apply_instructions')->nullable();
            $table->string('source_url')->nullable();
            $table->string('source_type')->default('manual');
            $table->string('source_hash', 64)->nullable()->index();
            $table->string('status')->default('pending_review');
            $table->text('rejection_reason')->nullable();
            $table->unsignedTinyInteger('scam_risk_score')->nullable();
            $table->text('scam_risk_notes')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_until')->nullable()->index();
            $table->boolean('is_urgent')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('apply_clicks')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'expires_at', 'is_featured', 'is_verified', 'published_at'], 'jobs_listing_idx');
            $table->index(['category_id', 'status']);
            $table->index(['district_id', 'status']);
            $table->index(['education', 'status']);
            $table->index(['job_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
