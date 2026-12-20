<?php

namespace Tests\Feature\Seo;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\JobStatus;
use App\Models\Article;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\JobCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DistrictSeeder::class,
            JobCategorySeeder::class,
        ]);
    }

    public function test_legacy_jobs_urls_redirect_301_to_loker(): void
    {
        $this->get('/jobs')->assertRedirect('/loker')->assertStatus(301);
        $this->get('/jobs/staff-admin')->assertRedirect('/loker/staff-admin')->assertStatus(301);
    }

    public function test_updating_job_and_article_slugs_creates_301_redirects(): void
    {
        $district = District::query()->firstOrFail();
        $category = JobCategory::query()->firstOrFail();
        $company = Company::query()->create([
            'name' => 'PT Redirect Test',
            'slug' => 'pt-redirect-test',
            'district_id' => $district->id,
        ]);

        $job = Job::query()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $district->id,
            'title' => 'Admin Lama',
            'slug' => 'admin-lama',
            'description' => 'Deskripsi loker.',
            'job_type' => 'full_time',
            'work_system' => 'onsite',
            'apply_method' => 'whatsapp',
            'apply_contact' => '081234567890',
            'status' => JobStatus::Published,
            'published_at' => now(),
            'expires_at' => now()->addDays(14),
        ]);

        $job->update(['slug' => 'admin-baru']);

        $this->get('/loker/admin-lama')
            ->assertRedirect('/loker/admin-baru')
            ->assertStatus(301);

        $article = Article::query()->create([
            'title' => 'Panduan Lama',
            'slug' => 'panduan-lama',
            'excerpt' => 'Ringkasan panduan.',
            'content' => 'Isi panduan lengkap.',
            'category' => ArticleCategory::cases()[0],
            'status' => ArticleStatus::Published,
            'published_at' => now(),
        ]);

        $article->update(['slug' => 'panduan-baru']);

        $this->get('/artikel/panduan-lama')
            ->assertRedirect('/artikel/panduan-baru')
            ->assertStatus(301);
    }
}
