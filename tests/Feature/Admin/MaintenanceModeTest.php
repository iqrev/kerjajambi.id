<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages\SettingsPage;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_toggle_maintenance_mode_without_blocking_admin_panel(): void
    {
        $this->seed(SettingSeeder::class);
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(SettingsPage::class)
            ->set('data.maintenance_mode', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(Setting::isMaintenanceEnabled());
        $this->get('/')->assertRedirect(route('pages.maintenance'));
        $this->get('/loker')->assertRedirect(route('pages.maintenance'));
        $this->get('/maintenance')
            ->assertServiceUnavailable()
            ->assertSee('Pemeliharaan sistem')
            ->assertSee('KerjaJambi sedang dalam pemeliharaan');
        $this->actingAs($admin)->get('/admin')->assertOk();

        Livewire::actingAs($admin)
            ->test(SettingsPage::class)
            ->set('data.maintenance_mode', false)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertFalse(Setting::isMaintenanceEnabled());
        $this->get('/')->assertOk();
        $this->get('/maintenance')->assertRedirect(route('home'));
    }
}
