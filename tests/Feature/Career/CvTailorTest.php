<?php

namespace Tests\Feature\Career;

use App\Enums\CvInputMode;
use App\Enums\CvProcessingStatus;
use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Filament\Resources\CvGenerations\Pages\ManageCvGenerations;
use App\Jobs\ProcessCvTailorJob;
use App\Livewire\Career\CvTailorForm;
use App\Models\AiUsageLog;
use App\Models\CvGeneration;
use App\Models\Job;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\AiManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class CvTailorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'kerjajambi.cv.enabled' => true,
            'kerjajambi.ai.enabled' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_cv_feature_is_disabled_by_default_and_hidden_from_public_ui(): void
    {
        config(['kerjajambi.cv.enabled' => false]);

        $job = Job::factory()->published()->create(['slug' => 'loker-tanpa-cv']);
        $admin = User::factory()->admin()->create();

        $this->get('/cek-cv')->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Cek CV')
            ->assertDontSee('Sesuaikan CV ATS');

        $this->get('/loker/'.$job->slug)
            ->assertOk()
            ->assertDontSee('Sesuaikan CV')
            ->assertDontSee('Cek CV');

        $this->actingAs($admin)->get('/admin/cv-generations')->assertForbidden();
    }

    public function test_ai_manager_supports_http_providers_retry_fallback_and_safe_usage_logging(): void
    {
        config([
            'kerjajambi.ai.provider' => 'gemini',
            'kerjajambi.ai.fallback_provider' => 'groq',
            'kerjajambi.ai.api_key' => 'test-api-key',
            'kerjajambi.ai.max_retries' => 1,
        ]);

        $groqJson = json_encode([
            'full_name' => 'Rizky Pratama',
            'headline' => 'Staf Administrasi',
            'email' => 'rizky@example.com',
            'phone' => '081270001122',
            'location' => 'Telanaipura, Kota Jambi',
            'summary' => 'Berpengalaman mengelola dokumen administrasi dan pencatatan kas.',
            'skills' => ['Excel', 'Administrasi'],
            'experiences' => [],
            'education' => [],
            'certifications' => [],
            'ats_notes' => [],
        ], JSON_THROW_ON_ERROR);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'server error'], 500),
            'api.groq.com/*' => Http::response([
                'model' => 'llama-3.3-70b-versatile',
                'choices' => [['message' => ['content' => $groqJson]]],
                'usage' => ['prompt_tokens' => 120, 'completion_tokens' => 85],
            ], 200),
        ]);

        $result = app(AiManager::class)->generateJson(
            feature: 'cv_tailor',
            promptVersion: 'cv_tailor_v1',
            systemPrompt: 'System prompt test',
            userPrompt: 'RAHASIA_TEKS_CV_RIZKY_PRATAMA',
        );

        $this->assertSame('groq', $result['provider']);
        $this->assertSame('Rizky Pratama', $result['data']['full_name']);
        $this->assertDatabaseHas('ai_usage_logs', ['provider' => 'gemini', 'status' => 'failed', 'error_code' => 'http_500']);
        $this->assertDatabaseHas('ai_usage_logs', ['provider' => 'groq', 'status' => 'success']);

        $allLogsJson = (string) json_encode(AiUsageLog::query()->get()->toArray());
        $this->assertStringNotContainsString('RAHASIA_TEKS_CV_RIZKY_PRATAMA', $allLogsJson);

        // Malformed JSON must be rejected.
        config(['kerjajambi.ai.fallback_provider' => null]);
        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'model' => 'claude-3-5-haiku-latest',
                'content' => [['text' => 'bukan json valid']],
                'usage' => ['input_tokens' => 10, 'output_tokens' => 5],
            ], 200),
        ]);

        $this->expectException(RuntimeException::class);
        app(AiManager::class)->generateJson(
            feature: 'cv_tailor',
            promptVersion: 'cv_tailor_v1',
            systemPrompt: 'System prompt test',
            userPrompt: 'User prompt test',
            options: ['provider' => 'claude'],
        );
    }

    public function test_cv_form_validates_mime_creates_unpaid_order_without_running_ai(): void
    {
        Storage::fake('private_cv');
        Storage::fake('public');
        Queue::fake();

        Setting::setValue('cv_price', 20000, 'pricing', 'integer');
        $job = Job::factory()->published()->create(['title' => 'Admin Operasional', 'slug' => 'admin-operasional-cv-test']);

        $this->get('/cek-cv?job='.$job->slug)
            ->assertOk()
            ->assertSee('Admin Operasional')
            ->assertSee('Rp20.000');

        // Reject spoofed .pdf containing plain text.
        $spoofedPdf = UploadedFile::fake()->createWithContent('spoofed.pdf', 'plain text disguised as pdf');

        Livewire::test(CvTailorForm::class)
            ->set('cv_file', $spoofedPdf)
            ->assertHasErrors(['cv_file']);

        // Accept valid manual input order without dispatching ProcessCvTailorJob before payment.
        Livewire::test(CvTailorForm::class, ['selectedJob' => $job])
            ->call('setInputMode', 'manual')
            ->set('manual_headline', 'Admin Operasional & Kas')
            ->set('manual_location', 'Telanaipura, Kota Jambi')
            ->set('manual_summary', 'Teliti menyusun laporan harian.')
            ->set('manual_skills', 'Microsoft Excel, Administrasi')
            ->set('manual_experience', 'Admin di CV Maju (2023 - 2025)')
            ->set('manual_education', 'S1 Manajemen Universitas Jambi (2019 - 2023)')
            ->set('customer_name', 'Siti Rahma')
            ->set('customer_email', 'siti@example.com')
            ->set('customer_phone', '081277778888')
            ->set('privacy_accepted', true)
            ->call('submit')
            ->assertHasNoErrors();

        $cv = CvGeneration::query()->firstOrFail();

        $this->assertSame(20000, $cv->amount);
        $this->assertSame(CvInputMode::Manual, $cv->input_mode);
        $this->assertSame(PaymentStatus::Pending, $cv->payment_status);
        $this->assertSame(CvProcessingStatus::WaitingPayment, $cv->processing_status);
        $this->assertSame($job->id, $cv->job_id);
        Queue::assertNotPushed(ProcessCvTailorJob::class);

        // Verify real PDF upload lands exclusively on private_cv, never public.
        $minimalPdf = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
        $realPdf = UploadedFile::fake()->createWithContent('cv-siti.pdf', $minimalPdf);

        Livewire::test(CvTailorForm::class)
            ->set('cv_file', $realPdf)
            ->set('customer_name', 'Budi Santoso')
            ->set('customer_email', 'budi@example.com')
            ->set('customer_phone', '081299990000')
            ->set('privacy_accepted', true)
            ->call('submit')
            ->assertHasNoErrors();

        $uploadedCv = CvGeneration::query()->where('customer_name', 'Budi Santoso')->firstOrFail();
        $this->assertNotNull($uploadedCv->original_file_path);
        Storage::disk('private_cv')->assertExists((string) $uploadedCv->original_file_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_paid_webhook_dispatches_job_generates_ats_pdf_and_enforces_signed_download(): void
    {
        Storage::fake('private_cv');
        Queue::fake();
        config(['kerjajambi.ai.provider' => 'mock']);

        $cv = CvGeneration::factory()->create([
            'tracking_code' => 'CV-20261219-ABCD',
            'customer_name' => 'Dina Lestari',
            'customer_email' => 'dina.rahasia@example.com',
            'customer_phone' => '081288889999',
            'input_mode' => CvInputMode::Manual,
            'manual_input_payload' => [
                'headline' => 'Kasir & Pelayanan',
                'location' => 'Jelutung, Kota Jambi',
                'summary' => 'Berpengalaman mengoperasikan mesin POS.',
                'skills' => 'POS Kasir, Excel',
                'experience' => 'Kasir di Toko Sejahtera (2024 - 2025)',
                'education' => 'SMK Akuntansi Jambi (2020 - 2023)',
                'certifications' => '',
            ],
            'amount' => 15000,
            'payment_status' => PaymentStatus::Pending,
            'processing_status' => CvProcessingStatus::WaitingPayment,
        ]);

        Payment::factory()->create([
            'order_type' => OrderType::CvGeneration,
            'order_id' => $cv->id,
            'gateway' => PaymentGateway::Mock,
            'gateway_reference' => 'CV-20261219-ABCD',
            'amount' => 15000,
            'status' => PaymentStatus::Pending,
        ]);

        $payload = [
            'gateway_reference' => 'CV-20261219-ABCD',
            'status' => 'paid',
            'amount' => 15000,
            'payment_method' => 'qris',
        ];
        $sig = hash_hmac('sha256', json_encode($payload, JSON_THROW_ON_ERROR), (string) config('app.key'));

        $this->postJson('/webhooks/payment/mock', $payload, ['X-Mock-Signature' => $sig])->assertOk();

        $cv->refresh();
        $this->assertSame(PaymentStatus::Paid, $cv->payment_status);
        $this->assertSame(CvProcessingStatus::Queued, $cv->processing_status);
        Queue::assertPushed(ProcessCvTailorJob::class, fn (ProcessCvTailorJob $job) => $job->cvGenerationId === $cv->id);

        app()->call([new ProcessCvTailorJob($cv->id), 'handle']);

        $cv->refresh();
        $this->assertSame(CvProcessingStatus::Completed, $cv->processing_status);
        $this->assertSame('mock', $cv->ai_provider);
        $this->assertNotNull($cv->output_file_path);
        $this->assertNotNull($cv->download_expires_at);
        Storage::disk('private_cv')->assertExists((string) $cv->output_file_path);

        $pdfBytes = (string) Storage::disk('private_cv')->get((string) $cv->output_file_path);
        $this->assertStringStartsWith('%PDF-', $pdfBytes);

        // Public status page hides PII and includes signed download URL.
        $statusHtml = (string) $this->get('/cek-cv/status/'.$cv->tracking_code)
            ->assertOk()
            ->assertSee('CV ATS Kamu Sudah Siap Diunduh')
            ->assertDontSee('dina.rahasia@example.com')
            ->assertDontSee('081288889999')
            ->getContent();

        $this->assertStringContainsString('/cek-cv/download/'.$cv->tracking_code, $statusHtml);

        $signedUrl = URL::temporarySignedRoute('career.cv.download', $cv->download_expires_at, ['code' => $cv->tracking_code]);

        $downloadResponse = $this->get($signedUrl);
        $downloadResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $downloadResponse->headers->get('Content-Type'));

        // Unsigned or tampered download requests must be rejected.
        $this->get('/cek-cv/download/'.$cv->tracking_code)->assertForbidden();
        $this->get($signedUrl.'tamper')->assertForbidden();

        // Expired signed URL must return 403 after 24h window passes.
        Carbon::setTestNow(now()->addHours(25));
        $this->get($signedUrl)->assertForbidden();
    }

    public function test_cv_purge_expired_command_deletes_files_and_manual_payload_while_keeping_transaction(): void
    {
        Storage::fake('private_cv');
        Storage::disk('private_cv')->put('originals/CV-PURGE-1.pdf', 'original bytes');
        Storage::disk('private_cv')->put('outputs/CV-PURGE-1.pdf', 'output pdf bytes');

        $cv = CvGeneration::factory()->create([
            'tracking_code' => 'CV-PURGE-1',
            'input_mode' => CvInputMode::Upload,
            'original_file_path' => 'originals/CV-PURGE-1.pdf',
            'output_file_path' => 'outputs/CV-PURGE-1.pdf',
            'manual_input_payload' => ['summary' => 'Data sensitif harus terhapus'],
            'amount' => 15000,
            'payment_status' => PaymentStatus::Paid,
            'processing_status' => CvProcessingStatus::Completed,
            'download_expires_at' => now()->subMinute(),
            'data_expires_at' => now()->subMinute(),
        ]);

        $payment = Payment::factory()->create([
            'order_type' => OrderType::CvGeneration,
            'order_id' => $cv->id,
            'amount' => 15000,
            'status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);

        $this->artisan('cv:purge-expired')->assertExitCode(0);

        Storage::disk('private_cv')->assertMissing('originals/CV-PURGE-1.pdf');
        Storage::disk('private_cv')->assertMissing('outputs/CV-PURGE-1.pdf');

        $cv->refresh();
        $this->assertNull($cv->original_file_path);
        $this->assertNull($cv->output_file_path);
        $this->assertNull($cv->manual_input_payload);
        $this->assertSame(CvProcessingStatus::Expired, $cv->processing_status);
        $this->assertSame('CV-PURGE-1', $cv->tracking_code);
        $this->assertSame(15000, $cv->amount);
        $this->assertSame(PaymentStatus::Paid, $cv->payment_status);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => PaymentStatus::Paid->value]);
    }

    public function test_cv_page_renders_live_watermarked_preview_before_payment_without_running_ai(): void
    {
        Queue::fake();

        $this->get('/cek-cv')
            ->assertOk()
            ->assertSee('Pratinjau CV ATS (1 Kolom)')
            ->assertSee('PREVIEW KERJAJAMBI.ID')
            ->assertSee('Bayar & Unduh PDF Tanpa Watermark', false);

        Livewire::test(CvTailorForm::class)
            ->call('setInputMode', 'manual')
            ->set('customer_name', 'Nadia Putri')
            ->set('manual_headline', 'Admin Logistik Jambi')
            ->set('manual_skills', 'Excel, SAP')
            ->set('manual_education', 'S1 Ekonomi UNJA')
            ->assertSee('Nadia Putri')
            ->assertSee('Admin Logistik Jambi')
            ->assertSee('Excel, SAP')
            ->assertSee('S1 Ekonomi UNJA')
            ->assertSee('PREVIEW KERJAJAMBI.ID')
            ->assertSee('Mode Pratinjau - Ber-Watermark');

        Queue::assertNotPushed(ProcessCvTailorJob::class);
        $this->assertSame(0, AiUsageLog::query()->count());
    }

    public function test_admin_can_access_cv_generations_and_moderator_gets_403(): void
    {
        Queue::fake();

        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($admin)->get('/admin/cv-generations')->assertOk();
        $this->actingAs($moderator)->get('/admin/cv-generations')->assertForbidden();

        $cv = CvGeneration::factory()->create([
            'payment_status' => PaymentStatus::Pending,
            'processing_status' => CvProcessingStatus::WaitingPayment,
        ]);
        Payment::factory()->create([
            'order_type' => OrderType::CvGeneration,
            'order_id' => $cv->id,
            'amount' => $cv->amount,
            'status' => PaymentStatus::Pending,
        ]);

        Livewire::actingAs($admin)
            ->test(ManageCvGenerations::class)
            ->callTableAction('mark_paid_and_process', $cv);

        $cv->refresh();
        $this->assertSame(PaymentStatus::Paid, $cv->payment_status);
        $this->assertSame(CvProcessingStatus::Queued, $cv->processing_status);
        Queue::assertPushed(ProcessCvTailorJob::class, fn (ProcessCvTailorJob $job) => $job->cvGenerationId === $cv->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'cv_generation.marked_paid_manual', 'model_id' => $cv->id]);
    }
}
