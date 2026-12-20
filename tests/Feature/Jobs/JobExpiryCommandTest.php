<?php

namespace Tests\Feature\Jobs;

use App\Enums\JobStatus;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class JobExpiryCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_jobs_expire_command_marks_due_jobs_expired_and_preserves_public_url(): void
    {
        $dueJob = Job::factory()->published()->featured()->create([
            'slug' => 'loker-lewat-batas',
            'expires_at' => now()->subHour(),
        ]);

        $activeJob = Job::factory()->published()->featured()->create([
            'slug' => 'loker-masih-aktif',
            'expires_at' => now()->addDays(10),
        ]);

        $this->artisan('jobs:expire')->assertExitCode(0);

        $dueJob->refresh();
        $this->assertSame(JobStatus::Expired, $dueJob->status);
        $this->assertFalse($dueJob->is_featured);
        $this->assertSame('loker-lewat-batas', $dueJob->slug);

        $this->get('/loker/loker-lewat-batas')->assertOk();

        $activeJob->refresh();
        $this->assertSame(JobStatus::Published, $activeJob->status);
        $this->assertTrue($activeJob->is_featured);
    }

    public function test_jobs_expire_featured_command_turns_off_expired_featured_placement(): void
    {
        $expiredFeatured = Job::factory()->published()->create([
            'is_featured' => true,
            'featured_until' => now()->subMinute(),
            'expires_at' => now()->addDays(15),
        ]);

        $validFeatured = Job::factory()->published()->create([
            'is_featured' => true,
            'featured_until' => now()->addDays(5),
            'expires_at' => now()->addDays(15),
        ]);

        $this->artisan('jobs:expire-featured')->assertExitCode(0);

        $this->assertFalse($expiredFeatured->fresh()->is_featured);
        $this->assertSame(JobStatus::Published, $expiredFeatured->fresh()->status);
        $this->assertTrue($validFeatured->fresh()->is_featured);
    }

    public function test_schedule_list_registers_expiry_commands(): void
    {
        Artisan::call('schedule:list');
        $output = Artisan::output();

        $this->assertStringContainsString('jobs:expire', $output);
        $this->assertStringContainsString('jobs:expire-featured', $output);
    }
}
