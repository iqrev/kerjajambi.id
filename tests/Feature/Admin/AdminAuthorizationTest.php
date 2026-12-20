<?php

namespace Tests\Feature\Admin;

use App\Models\Job;
use App\Models\User;
use App\Services\Audit\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_accessible(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_inactive_user_cannot_access_admin_panel(): void
    {
        $inactiveAdmin = User::factory()->admin()->inactive()->create();

        $this->actingAs($inactiveAdmin)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_dashboard_jobs_and_payments(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/jobs')->assertOk();
        $this->actingAs($admin)->get('/admin/payments')->assertOk();
    }

    public function test_moderator_can_access_jobs_but_receives_403_on_payments(): void
    {
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($moderator)->get('/admin')->assertOk();
        $this->actingAs($moderator)->get('/admin/jobs')->assertOk();
        $this->actingAs($moderator)->get('/admin/payments')->assertForbidden();
    }

    public function test_audit_log_service_records_action_and_redacts_sensitive_fields(): void
    {
        $admin = User::factory()->admin()->create();
        $job = Job::factory()->published()->create();

        $log = app(AuditLogService::class)->record(
            action: 'job.published',
            model: $job,
            oldValues: ['status' => 'pending_review', 'password' => 'secret'],
            newValues: ['status' => 'published', 'customer_email' => 'pelamar@example.com'],
            actor: $admin,
            ipAddress: '127.0.0.1',
        );

        $this->assertDatabaseHas('audit_logs', [
            'id' => $log->id,
            'user_id' => $admin->id,
            'action' => 'job.published',
            'model_id' => $job->id,
        ]);

        $this->assertSame('[REDACTED]', $log->old_values['password']);
        $this->assertSame('[REDACTED]', $log->new_values['customer_email']);
    }
}
