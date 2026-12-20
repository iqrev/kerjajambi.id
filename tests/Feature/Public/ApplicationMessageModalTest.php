<?php

namespace Tests\Feature\Public;

use App\Livewire\Jobs\ApplicationMessageModal;
use App\Models\Company;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ApplicationMessageModalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['kerjajambi.ai.enabled' => true]);
    }

    public function test_application_message_feature_is_hidden_and_blocked_when_ai_disabled(): void
    {
        config(['kerjajambi.ai.enabled' => false]);
        $job = Job::factory()->published()->create(['slug' => 'loker-ai-mati']);

        $this->get('/loker/'.$job->slug)
            ->assertOk()
            ->assertDontSee('Buat Pesan Lamaran');

        Livewire::test(ApplicationMessageModal::class, ['jobId' => $job->id])
            ->call('openModal')
            ->set('applicant_name', 'Siti Aminah')
            ->call('generateMessage')
            ->assertHasErrors(['applicant_name']);
    }

    public function test_generates_whatsapp_and_email_messages_and_escapes_xss(): void
    {
        $company = Company::factory()->create(['name' => 'PT Jambi Mandiri']);
        $job = Job::factory()->published()->create([
            'company_id' => $company->id,
            'title' => 'Admin Keuangan',
        ]);

        Livewire::test(ApplicationMessageModal::class, ['jobId' => $job->id])
            ->call('openModal')
            ->set('channel', 'whatsapp')
            ->set('applicant_name', 'Siti Aminah')
            ->set('applicant_summary', 'Lulusan S1 Akuntansi')
            ->call('generateMessage')
            ->assertHasNoErrors()
            ->assertSee('Halo Bapak/Ibu HRD PT Jambi Mandiri')
            ->assertSee('Siti Aminah')
            ->assertSee('Admin Keuangan')
            ->set('channel', 'email')
            ->set('applicant_name', '<script>alert(1)</script>')
            ->call('generateMessage')
            ->assertHasNoErrors()
            ->assertSee('Subject Email')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_rate_limit_blocks_sixth_generation_within_ten_minutes(): void
    {
        $job = Job::factory()->published()->create();

        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(ApplicationMessageModal::class, ['jobId' => $job->id])
                ->call('openModal')
                ->set('applicant_name', 'Pelamar '.$i)
                ->call('generateMessage')
                ->assertHasNoErrors();
        }

        Livewire::test(ApplicationMessageModal::class, ['jobId' => $job->id])
            ->call('openModal')
            ->set('applicant_name', 'Pelamar 6')
            ->call('generateMessage')
            ->assertHasErrors(['applicant_name']);
    }
}
