<?php

namespace Tests\Feature\Public;

use App\Enums\ApplyMethod;
use App\Enums\JobEventType;
use App\Models\Job;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobDetailAndApplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_job_detail_renders_all_blocks_increments_views_and_logs_event(): void
    {
        $job = Job::factory()->published()->verified()->withoutSalary()->create([
            'title' => 'Kasir Kedai Kopi',
            'slug' => 'kasir-kedai-kopi',
            'salary_min' => 2500000,
        ]);

        Model::preventLazyLoading();

        try {
            $this->get('/loker/kasir-kedai-kopi')
                ->assertOk()
                ->assertSee('Kasir Kedai Kopi')
                ->assertSee('Informasi Lowongan')
                ->assertSee('Informasi Perusahaan')
                ->assertSee('Sumber dan Verifikasi')
                ->assertSee('KerjaJambi tidak pernah meminta biaya kepada pencari kerja untuk melamar lowongan.')
                ->assertDontSee('Rp2.500.000');
        } finally {
            Model::preventLazyLoading(false);
        }

        $job->refresh();
        $this->assertSame(1, $job->views_count);
        $this->assertDatabaseHas('job_events', [
            'job_id' => $job->id,
            'event_type' => JobEventType::View->value,
        ]);
    }

    public function test_pending_and_rejected_jobs_return_404(): void
    {
        Job::factory()->pendingReview()->create(['slug' => 'loker-pending']);
        Job::factory()->rejected()->create(['slug' => 'loker-rejected']);

        $this->get('/loker/loker-pending')->assertNotFound();
        $this->get('/loker/loker-rejected')->assertNotFound();
    }

    public function test_apply_redirect_tracks_clicks_and_rejects_unsafe_url_schemes(): void
    {
        $waJob = Job::factory()->published()->create([
            'slug' => 'loker-wa',
            'apply_method' => ApplyMethod::Whatsapp,
            'apply_contact' => '081274009999',
        ]);

        $waResponse = $this->get('/loker/loker-wa/lamar');
        $waResponse->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/6281274009999', (string) $waResponse->headers->get('Location'));

        $this->assertSame(1, $waJob->fresh()->apply_clicks);
        $this->assertDatabaseHas('job_events', [
            'job_id' => $waJob->id,
            'event_type' => JobEventType::ApplyWhatsapp->value,
        ]);

        Job::factory()->published()->create([
            'slug' => 'loker-unsafe',
            'apply_method' => ApplyMethod::ExternalUrl,
            'apply_url' => 'javascript:alert(1)',
        ]);

        $this->get('/loker/loker-unsafe/lamar')->assertStatus(422);
    }

    public function test_expired_job_returns_200_shows_alternatives_and_rejects_apply_redirect(): void
    {
        $expiredJob = Job::factory()->expired()->create([
            'title' => 'Posisi Sudah Tutup',
            'slug' => 'posisi-sudah-tutup',
        ]);

        Job::factory()->count(3)->published()->create([
            'category_id' => $expiredJob->category_id,
            'district_id' => $expiredJob->district_id,
        ]);

        $this->get('/loker/posisi-sudah-tutup')
            ->assertOk()
            ->assertSee('Kedaluwarsa')
            ->assertSee('Lowongan Sudah Tutup')
            ->assertSee('Rekomendasi Lowongan Aktif Lainnya');

        $this->get('/loker/posisi-sudah-tutup/lamar')->assertStatus(410);
        $this->assertSame(0, $expiredJob->fresh()->apply_clicks);
    }
}
