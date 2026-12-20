<?php

namespace Tests\Feature\Admin;

use App\Enums\AiIngestionInputType;
use App\Enums\JobStatus;
use App\Enums\ScamRiskLevel;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\User;
use App\Services\Job\JobDuplicateService;
use App\Services\Job\JobExtractionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AiSmartIngestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['kerjajambi.ai.enabled' => true]);
    }

    public function test_ai_smart_ingest_is_disabled_by_default(): void
    {
        config(['kerjajambi.ai.enabled' => false]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/ai-smart-ingest')->assertForbidden();
        $this->actingAs($admin)->get('/admin/ai-ingestions')->assertForbidden();
    }

    public function test_text_image_and_url_ingest_detect_risk_duplicates_and_never_auto_publish(): void
    {
        Storage::fake('private_ingest');

        $district = District::factory()->create(['name' => 'Telanaipura', 'slug' => 'telanaipura']);
        $category = JobCategory::factory()->create(['name' => 'Retail', 'slug' => 'retail']);
        $admin = User::factory()->admin()->create();

        $service = app(JobExtractionService::class);

        // 1. Text ingest with high scam risk keywords
        $risky = $service->ingestText("Lowongan Admin Tanpa Syarat\nWajib transfer biaya admin dan deposit seragam.");
        $this->assertSame(AiIngestionInputType::Text, $risky->input_type);
        $this->assertGreaterThanOrEqual(80, $risky->scam_risk_score);
        $this->assertSame(ScamRiskLevel::Critical, $risky->scam_risk_level);

        // 2. Image ingest stores file on private_ingest
        $png = UploadedFile::fake()->image('poster-loker.png', 400, 400);
        $imageIngest = $service->ingestImage($png);
        $this->assertSame(AiIngestionInputType::Image, $imageIngest->input_type);
        Storage::disk('private_ingest')->assertExists((string) $imageIngest->original_file_path);

        // 3. URL ingest with fake external HTTP response
        Http::fake([
            'example.com/*' => Http::response('<html><body><h1>Lowongan Kasir Jambi</h1><p>Hubungi 081274009988</p></body></html>', 200),
        ]);
        $urlIngest = $service->ingestUrl('https://example.com/loker-kasir');
        $this->assertSame(AiIngestionInputType::Url, $urlIngest->input_type);

        // 4. Saving reviewed ingestion creates pending_review job (zero auto-publish)
        $job = $service->createPendingJobFromIngestion($urlIngest, [
            'company_name' => 'Toko Contoh Jambi',
            'title' => 'Kasir Jambi',
            'category_id' => $category->id,
            'district_id' => $district->id,
            'description' => 'Melayani transaksi kasir dan merapikan etalase harian.',
            'apply_method' => 'whatsapp',
            'apply_contact' => '081274009988',
        ], $admin);

        $this->assertSame(JobStatus::PendingReview, $job->status);
        $this->assertNull($job->published_at);

        // 5. Duplicate hash check detects existing job
        $hash = app(JobDuplicateService::class)->computeHash('Toko Contoh Jambi', 'Kasir Jambi', 'Telanaipura', 'https://example.com/loker-kasir');
        $this->assertSame($job->id, app(JobDuplicateService::class)->findDuplicateJobId($hash));
    }

    public function test_ingest_rejects_spoofed_mime_and_ssrf_urls_and_enforces_admin_rbac(): void
    {
        $service = app(JobExtractionService::class);

        $spoofed = UploadedFile::fake()->createWithContent('fake.png', 'not an image');
        try {
            $service->ingestImage($spoofed);
            $this->fail('Expected ValidationException for spoofed image MIME.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('poster_image', $e->errors());
        }

        foreach (['http://127.0.0.1/admin', 'http://localhost/test', 'ftp://example.com/file', 'http://169.254.169.254/latest'] as $badUrl) {
            try {
                $service->ingestUrl($badUrl);
                $this->fail("Expected SSRF ValidationException for {$badUrl}");
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('source_url', $e->errors());
            }
        }

        $this->assertSame(ScamRiskLevel::Low, ScamRiskLevel::fromScore(10));
        $this->assertSame(ScamRiskLevel::Medium, ScamRiskLevel::fromScore(40));
        $this->assertSame(ScamRiskLevel::High, ScamRiskLevel::fromScore(65));
        $this->assertSame(ScamRiskLevel::Critical, ScamRiskLevel::fromScore(90));

        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($admin)->get('/admin/ai-smart-ingest')->assertOk();
        $this->actingAs($admin)->get('/admin/ai-ingestions')->assertOk();
        $this->actingAs($moderator)->get('/admin/ai-smart-ingest')->assertForbidden();
        $this->actingAs($moderator)->get('/admin/ai-ingestions')->assertForbidden();
    }
}
