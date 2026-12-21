<?php

namespace Tests\Feature\Admin;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Filament\Pages\HomeSponsorRailsPage;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HomeSponsorRailsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_left_and_right_rail_panels_independently(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(HomeSponsorRailsPage::class)
            ->set('data.left_status', SponsorStatus::Active->value)
            ->set('data.left_name', 'Sponsor Panel Kiri')
            ->set('data.left_description', 'Iklan sisi kiri.')
            ->set('data.left_destination_url', 'https://example.com/kiri')
            ->set('data.left_start_at', now()->subDay()->format('Y-m-d H:i:s'))
            ->set('data.left_end_at', now()->addDays(30)->format('Y-m-d H:i:s'))
            ->set('data.right_status', SponsorStatus::Active->value)
            ->set('data.right_name', 'Sponsor Panel Kanan')
            ->set('data.right_description', 'Iklan sisi kanan.')
            ->set('data.right_destination_url', 'https://example.com/kanan')
            ->set('data.right_start_at', now()->subDay()->format('Y-m-d H:i:s'))
            ->set('data.right_end_at', now()->addDays(30)->format('Y-m-d H:i:s'))
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('sponsors', [
            'name' => 'Sponsor Panel Kiri',
            'placement' => SponsorPlacement::LeftRail->value,
            'status' => SponsorStatus::Active->value,
        ]);
        $this->assertDatabaseHas('sponsors', [
            'name' => 'Sponsor Panel Kanan',
            'placement' => SponsorPlacement::RightRail->value,
            'status' => SponsorStatus::Active->value,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'sponsor.rail_created']);
    }

    public function test_moderator_cannot_manage_homepage_sponsor_rails(): void
    {
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($moderator)
            ->get('/admin/homepage-sponsor-rails')
            ->assertForbidden();
    }

    public function test_admin_can_edit_the_sponsor_in_an_existing_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $sponsor = Sponsor::query()->create([
            'name' => 'Nama Lama',
            'placement' => SponsorPlacement::LeftRail,
            'destination_url' => 'https://example.com/lama',
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(30),
            'status' => SponsorStatus::Active,
        ]);

        Livewire::actingAs($admin)
            ->test(HomeSponsorRailsPage::class)
            ->set('data.left_name', 'Nama Baru')
            ->set('data.left_destination_url', 'https://example.com/baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('sponsors', 1);
        $this->assertDatabaseHas('sponsors', [
            'id' => $sponsor->id,
            'name' => 'Nama Baru',
            'placement' => SponsorPlacement::LeftRail->value,
            'destination_url' => 'https://example.com/baru',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'sponsor.rail_updated',
            'model_id' => $sponsor->id,
        ]);
    }
}
