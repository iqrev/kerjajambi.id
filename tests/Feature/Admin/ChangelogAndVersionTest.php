<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChangelogAndVersionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_website_version_and_changelog_page_is_accessible(): void
    {
        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();
        $version = (string) config('kerjajambi.app.version');

        $this->assertNotEmpty($version);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Versi Website')
            ->assertSee('v'.$version);

        $this->actingAs($admin)
            ->get('/admin/changelog')
            ->assertOk()
            ->assertSee('Changelog &amp; Versi Website', false)
            ->assertSee('v'.$version)
            ->assertSee('EcosystemPromoService');

        $this->actingAs($moderator)
            ->get('/admin/changelog')
            ->assertOk()
            ->assertSee('v'.$version);
    }

    public function test_guest_and_inactive_user_cannot_access_changelog_page(): void
    {
        $this->get('/admin/changelog')->assertRedirect('/admin/login');

        $inactive = User::factory()->inactive()->create();
        $this->actingAs($inactive)
            ->get('/admin/changelog')
            ->assertForbidden();
    }
}
