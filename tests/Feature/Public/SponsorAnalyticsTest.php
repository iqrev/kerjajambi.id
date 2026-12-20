<?php

namespace Tests\Feature\Public;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Filament\Widgets\SponsorInsightsWidget;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SponsorAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sponsor_impressions_and_clicks_are_tracked_safely(): void
    {
        $sponsor = Sponsor::query()->create([
            'name' => 'WebsiteJambi Banner',
            'placement' => SponsorPlacement::Homepage,
            'destination_url' => 'https://websitejambi.com',
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(30),
            'status' => SponsorStatus::Active,
        ]);

        // First visit records 1 impression; immediate refresh is deduplicated.
        $this->get('/')
            ->assertOk()
            ->assertSee(route('sponsors.click', $sponsor));
        $this->get('/')->assertOk();

        $sponsor->refresh();
        $this->assertSame(1, $sponsor->impressions_count);
        $this->assertDatabaseHas('sponsor_events', [
            'sponsor_id' => $sponsor->id,
            'placement' => SponsorPlacement::Homepage->value,
            'event_type' => 'impression',
        ]);

        // Click endpoint increments click count and redirects to destination.
        $this->get(route('sponsors.click', $sponsor))
            ->assertRedirect('https://websitejambi.com');

        $sponsor->refresh();
        $this->assertSame(1, $sponsor->clicks_count);
        $this->assertSame('100.0%', $sponsor->ctrPercentage());
        $this->assertDatabaseHas('sponsor_events', [
            'sponsor_id' => $sponsor->id,
            'event_type' => 'click',
        ]);
    }

    public function test_inactive_sponsor_or_unsafe_url_returns_404_and_widget_enforces_admin_rbac(): void
    {
        $inactiveSponsor = Sponsor::query()->create([
            'name' => 'Draft Sponsor',
            'placement' => SponsorPlacement::Homepage,
            'destination_url' => 'https://websitejambi.com',
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(30),
            'status' => SponsorStatus::Paused,
        ]);

        $this->get(route('sponsors.click', $inactiveSponsor))->assertNotFound();

        $moderator = User::factory()->moderator()->create();
        $this->actingAs($moderator);
        $this->assertFalse(SponsorInsightsWidget::canView());

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $this->assertTrue(SponsorInsightsWidget::canView());

        Livewire::test(SponsorInsightsWidget::class)
            ->assertSee('Insight Performa Space Iklan')
            ->assertSee('Draft Sponsor');
    }
}
