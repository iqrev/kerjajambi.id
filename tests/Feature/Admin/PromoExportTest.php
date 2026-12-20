<?php

namespace Tests\Feature\Admin;

use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\User;
use App\Services\Job\PromoExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromoExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_promo_export_service_formats_whatsapp_instagram_and_hides_undisclosed_salary(): void
    {
        $district = District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $company = Company::factory()->create(['name' => 'Toko Ancol Bungo', 'district_id' => $district->id]);

        $disclosedJob = Job::factory()->published()->withSalary(2500000, 3200000)->create([
            'title' => 'Kasir Toko Bungo',
            'slug' => 'kasir-toko-bungo-promo',
            'company_id' => $company->id,
            'district_id' => $district->id,
        ]);

        $undisclosedJob = Job::factory()->published()->withoutSalary()->create([
            'title' => 'Admin Gudang Bungo',
            'slug' => 'admin-gudang-bungo-promo',
            'company_id' => $company->id,
            'district_id' => $district->id,
            'salary_min' => 4500000,
        ]);

        $service = app(PromoExportService::class);

        $waText = $service->formatWhatsApp($disclosedJob);
        $this->assertStringContainsString('Kasir Toko Bungo', $waText);
        $this->assertStringContainsString('Rp2.500.000 sampai Rp3.200.000', $waText);
        $this->assertStringContainsString('/loker/kasir-toko-bungo-promo', $waText);
        $this->assertStringNotContainsString('—', $waText);
        $this->assertStringNotContainsString('–', $waText);

        $igText = $service->formatInstagram($undisclosedJob);
        $this->assertStringContainsString('Admin Gudang Bungo', $igText);
        $this->assertStringNotContainsString('4.500.000', $igText);
        $this->assertStringContainsString('#lokerjambi', $igText);

        $digest = $service->formatDailyDigest(collect([$disclosedJob, $undisclosedJob]), 'whatsapp');
        $this->assertStringContainsString('1. Kasir Toko Bungo', $digest);
        $this->assertStringContainsString('2. Admin Gudang Bungo', $digest);
    }

    public function test_admin_and_moderator_can_access_promo_export_page(): void
    {
        Job::factory()->published()->create(['title' => 'Barista Telanaipura Promo']);

        $admin = User::factory()->admin()->create();
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($admin)
            ->get('/admin/promo-export')
            ->assertOk()
            ->assertSee('Barista Telanaipura Promo');

        $this->actingAs($moderator)
            ->get('/admin/promo-export')
            ->assertOk()
            ->assertSee('Barista Telanaipura Promo');
    }
}
