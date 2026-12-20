<?php

namespace Tests\Feature\Public;

use App\Enums\JobReportCategory;
use App\Enums\JobStatus;
use App\Livewire\Jobs\JobReportModal;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JobReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_report_without_changing_job_status(): void
    {
        $job = Job::factory()->published()->create(['title' => 'Admin Toko Jambi']);

        Livewire::test(JobReportModal::class, ['jobId' => $job->id, 'jobTitle' => $job->title])
            ->call('openModal')
            ->set('category', JobReportCategory::Scam->value)
            ->set('description', 'Pelamar diminta transfer biaya administrasi sebelum wawancara.')
            ->set('reporter_contact', 'pelapor@example.com')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $this->assertDatabaseHas('job_reports', [
            'job_id' => $job->id,
            'category' => JobReportCategory::Scam->value,
        ]);

        $this->assertSame(JobStatus::Published, $job->fresh()->status);
    }

    public function test_honeypot_blocks_silent_spam_and_rate_limit_blocks_sixth_report(): void
    {
        $job = Job::factory()->published()->create();

        Livewire::test(JobReportModal::class, ['jobId' => $job->id])
            ->set('website', 'https://spam.example.com')
            ->set('category', JobReportCategory::Closed->value)
            ->set('description', 'Ini kiriman bot spam yang mengisi honeypot.')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertDatabaseCount('job_reports', 0);

        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(JobReportModal::class, ['jobId' => $job->id])
                ->set('category', JobReportCategory::Closed->value)
                ->set('description', "Laporan sah ke-{$i} dari pengguna lokal.")
                ->call('submit')
                ->assertHasNoErrors();
        }

        $this->assertDatabaseCount('job_reports', 5);

        Livewire::test(JobReportModal::class, ['jobId' => $job->id])
            ->set('category', JobReportCategory::Closed->value)
            ->set('description', 'Laporan ke enam dalam satu jam yang harus ditolak.')
            ->call('submit')
            ->assertHasErrors(['rate_limit']);

        $this->assertDatabaseCount('job_reports', 5);
    }
}
