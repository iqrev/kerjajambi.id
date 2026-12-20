<?php

namespace Tests\Feature\Admin;

use App\Enums\JobStatus;
use App\Filament\Pages\SettingsPage;
use App\Filament\Widgets\BusinessStatsOverviewWidget;
use App\Filament\Widgets\JobsByCategoryChartWidget;
use App\Filament\Widgets\JobsByCityChartWidget;
use App\Filament\Widgets\JobStatsOverviewWidget;
use App\Filament\Widgets\OperationalInsightsStatsWidget;
use App\Filament\Widgets\PendingModerationJobsWidget;
use App\Filament\Widgets\TopPerformingJobsWidget;
use App\Filament\Widgets\TopSearchKeywordsWidget;
use App\Models\Job;
use App\Models\SearchLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardAndModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_stats_and_moderation_queue_widgets(): void
    {
        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($admin);
        $this->assertTrue(BusinessStatsOverviewWidget::canView());
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Lowongan Aktif')
            ->assertSee('Pendapatan Bulan Ini')
            ->assertSee('Antrian Moderasi Lowongan');

        $this->actingAs($moderator);
        $this->assertFalse(BusinessStatsOverviewWidget::canView());
        $this->get('/admin')
            ->assertOk()
            ->assertSee('Lowongan Aktif')
            ->assertSee('Antrian Moderasi Lowongan')
            ->assertDontSee('Pendapatan Bulan Ini');
    }

    public function test_pending_moderation_widget_can_approve_and_reject_jobs(): void
    {
        $admin = User::factory()->admin()->create();
        $jobToApprove = Job::factory()->pendingReview()->create(['title' => 'Kasir Cabang Telanaipura']);
        $jobToReject = Job::factory()->pendingReview()->create(['title' => 'Kurir Paket Fiktif']);

        Livewire::actingAs($admin)
            ->test(PendingModerationJobsWidget::class)
            ->callTableAction('approve_publish', $jobToApprove)
            ->callTableAction('reject', $jobToReject, ['reason' => 'Kontak perusahaan tidak valid.'])
            ->assertHasNoTableActionErrors();

        $this->assertSame(JobStatus::Published, $jobToApprove->fresh()->status);
        $this->assertSame(JobStatus::Rejected, $jobToReject->fresh()->status);
        $this->assertSame('Kontak perusahaan tidak valid.', $jobToReject->fresh()->rejection_reason);

        $this->assertDatabaseHas('audit_logs', ['action' => 'job.approved_published', 'model_id' => $jobToApprove->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.rejected', 'model_id' => $jobToReject->id]);
    }

    public function test_admin_only_modules_enforce_rbac_and_settings_persist(): void
    {
        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        foreach (['/admin/sponsors', '/admin/users', '/admin/settings'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
            $this->actingAs($moderator)->get($uri)->assertForbidden();
        }

        Livewire::actingAs($admin)
            ->test(SettingsPage::class)
            ->set('data.ai_enabled', true)
            ->set('data.cv_enabled', false)
            ->set('data.seo_site_title', 'KerjaJambi | Loker Jambi Terbaru 2026')
            ->set('data.seo_meta_description', 'Portal lowongan kerja se-Provinsi Jambi terpercaya.')
            ->set('data.contact_email', 'admin@kerjajambi.id')
            ->set('data.contact_whatsapp', '6281270009999')
            ->set('data.contact_address', 'Kota Jambi, Provinsi Jambi')
            ->set('data.cv_price', 15000)
            ->set('data.cv_download_expiry', 24)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(Setting::isAiEnabled());
        $this->assertFalse(Setting::isCvEnabled());
        $this->actingAs($admin)->get('/admin/ai-smart-ingest')->assertOk();

        Livewire::actingAs($admin)
            ->test(SettingsPage::class)
            ->set('data.ai_enabled', false)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertFalse(Setting::isAiEnabled());
        $this->actingAs($admin)->get('/admin/ai-smart-ingest')->assertForbidden();

        $this->assertSame('KerjaJambi | Loker Jambi Terbaru 2026', Setting::getValue('seo_site_title'));
        $this->assertSame('admin@kerjajambi.id', Setting::getValue('contact_email'));
        $this->assertDatabaseHas('audit_logs', ['action' => 'settings.updated']);
    }

    public function test_dashboard_widgets_enforce_authorization_empty_states_and_validation(): void
    {
        $inactive = User::factory()->create(['is_active' => false]);
        $this->actingAs($inactive);

        foreach ([
            JobStatsOverviewWidget::class,
            BusinessStatsOverviewWidget::class,
            PendingModerationJobsWidget::class,
            JobsByCategoryChartWidget::class,
            JobsByCityChartWidget::class,
            TopPerformingJobsWidget::class,
            OperationalInsightsStatsWidget::class,
            TopSearchKeywordsWidget::class,
        ] as $widgetClass) {
            $this->assertFalse($widgetClass::canView());
        }

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(TopPerformingJobsWidget::class)
            ->assertSee('Belum ada data performa loker');

        Livewire::test(TopSearchKeywordsWidget::class)
            ->assertSee('Belum ada riwayat pencarian');

        Livewire::test(JobsByCategoryChartWidget::class)->assertOk();
        Livewire::test(JobsByCityChartWidget::class)->assertOk();
        Livewire::test(OperationalInsightsStatsWidget::class)->assertOk();

        $pendingJob = Job::factory()->pendingReview()->create();
        Livewire::test(PendingModerationJobsWidget::class)
            ->callTableAction('reject', $pendingJob, ['reason' => 'abc'])
            ->assertHasTableActionErrors(['reason']);

        Job::factory()->published()->create([
            'title' => 'Developer Laravel Jambi',
            'views_count' => 120,
            'apply_clicks' => 15,
        ]);
        SearchLog::query()->create([
            'query' => 'laravel',
            'filters' => [],
            'results_count' => 1,
            'created_at' => now(),
        ]);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Developer Laravel Jambi')
            ->assertSee('laravel')
            ->assertSee('Data Pendukung Operasional');
    }
}
