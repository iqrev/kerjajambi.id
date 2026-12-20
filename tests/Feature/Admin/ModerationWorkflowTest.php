<?php

namespace Tests\Feature\Admin;

use App\Enums\JobStatus;
use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\Package;
use App\Models\User;
use App\Services\Job\JobPublishingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class ModerationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_publishing_service_actions_and_paid_featured_activation_write_audit_logs(): void
    {
        $admin = User::factory()->admin()->create();
        $package = Package::factory()->create([
            'is_featured' => true,
            'duration_days' => 30,
            'price' => 70000,
        ]);

        $job = Job::factory()->pendingReview()->create(['is_verified' => false]);
        $order = EmployerOrder::factory()->create([
            'job_id' => $job->id,
            'package_id' => $package->id,
            'payment_status' => PaymentStatus::Paid,
            'moderation_status' => ModerationStatus::PendingReview,
        ]);

        $service = app(JobPublishingService::class);

        $approved = $service->approveAndPublish($job, $admin);
        $this->assertSame(JobStatus::Published, $approved->status);
        $this->assertTrue($approved->is_featured);
        $this->assertNotNull($approved->featured_until);
        $this->assertSame(ModerationStatus::Approved, $order->fresh()->moderation_status);

        $verified = $service->toggleVerified($approved, $admin);
        $this->assertTrue($verified->is_verified);

        $urgent = $service->toggleUrgent($verified, $admin);
        $this->assertTrue($urgent->is_urgent);

        $featuredToggled = $service->toggleFeatured($urgent, 14, $admin);
        $this->assertFalse($featuredToggled->is_featured);

        $expired = $service->markExpired($featuredToggled, $admin);
        $this->assertSame(JobStatus::Expired, $expired->status);

        $this->assertDatabaseHas('audit_logs', ['action' => 'job.approved_published', 'model_id' => $job->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.verified_toggled', 'model_id' => $job->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.urgent_toggled', 'model_id' => $job->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.featured_toggled', 'model_id' => $job->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.marked_expired', 'model_id' => $job->id]);
    }

    public function test_reject_requires_reason_and_updates_order(): void
    {
        $admin = User::factory()->admin()->create();
        $job = Job::factory()->pendingReview()->create(['is_verified' => false]);
        $order = EmployerOrder::factory()->create(['job_id' => $job->id]);

        $service = app(JobPublishingService::class);

        $this->expectException(InvalidArgumentException::class);
        $service->reject($job, '   ', $admin);
    }

    public function test_reject_with_valid_reason_updates_job_order_and_audit_log(): void
    {
        $admin = User::factory()->admin()->create();
        $job = Job::factory()->pendingReview()->create(['is_verified' => false]);
        $order = EmployerOrder::factory()->create(['job_id' => $job->id]);

        $rejected = app(JobPublishingService::class)->reject($job, 'Kontak perusahaan tidak valid.', $admin);

        $this->assertSame(JobStatus::Rejected, $rejected->status);
        $this->assertSame('Kontak perusahaan tidak valid.', $rejected->rejection_reason);
        $this->assertSame(ModerationStatus::Rejected, $order->fresh()->moderation_status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'job.rejected', 'model_id' => $job->id]);
    }

    public function test_all_nine_filament_resources_enforce_admin_vs_moderator_rbac(): void
    {
        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        $allowedForModerator = [
            '/admin/jobs',
            '/admin/companies',
            '/admin/job-reports',
        ];

        $adminOnly = [
            '/admin/employer-orders',
            '/admin/job-categories',
            '/admin/districts',
            '/admin/packages',
            '/admin/payments',
            '/admin/audit-logs',
        ];

        foreach (array_merge($allowedForModerator, $adminOnly) as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        foreach ($allowedForModerator as $url) {
            $this->actingAs($moderator)->get($url)->assertOk();
        }

        foreach ($adminOnly as $url) {
            $this->actingAs($moderator)->get($url)->assertForbidden();
        }
    }
}
