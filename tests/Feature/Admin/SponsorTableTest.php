<?php

namespace Tests\Feature\Admin;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Filament\Resources\Sponsors\Pages\ManageSponsors;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SponsorTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_sponsors_page_displays_all_placements_including_empty_slots_in_one_table(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $moderator = User::factory()->create(['role' => 'moderator', 'is_active' => true]);

        Sponsor::create([
            'name' => 'Sponsor Beranda',
            'placement' => SponsorPlacement::Homepage,
            'destination_url' => 'https://websitejambi.com',
            'price' => 500000,
            'status' => SponsorStatus::Active,
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(10),
        ]);

        $this->actingAs($moderator)
            ->get('/admin/sponsors')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/sponsors')
            ->assertOk()
            ->assertSee('Sponsor Beranda')
            ->assertSee('Beranda Bawah')
            ->assertSee('Sidebar Detail Loker')
            ->assertSee('Rail Iklan Kiri')
            ->assertSee('Belum ada sponsor')
            ->assertSee('Kosong')
            ->assertDontSee('Penempatan sponsor');

        Livewire::actingAs($admin)
            ->test(ManageSponsors::class)
            ->assertOk()
            ->assertCanSeeTableRecords([
                'empty-'.SponsorPlacement::JobDetail->value,
                'empty-'.SponsorPlacement::LeftRail->value,
            ]);
    }
}
