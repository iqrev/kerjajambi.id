<?php

namespace Tests\Feature\Public;

use App\Enums\JobStatus;
use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Setting;
use App\Models\Sponsor;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\JobCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SponsorSlotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            DistrictSeeder::class,
            JobCategorySeeder::class,
        ]);
    }

    public function test_empty_ad_slots_render_size_thumbnails_and_can_be_toggled_off(): void
    {
        $district = District::query()->firstOrFail();
        $category = JobCategory::query()->firstOrFail();
        $company = Company::query()->create([
            'name' => 'PT Uji Iklan',
            'slug' => 'pt-uji-iklan',
            'district_id' => $district->id,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            Job::query()->create([
                'company_id' => $company->id,
                'category_id' => $category->id,
                'district_id' => $district->id,
                'title' => "Posisi Uji {$i}",
                'slug' => "posisi-uji-{$i}",
                'description' => 'Deskripsi loker.',
                'job_type' => 'full_time',
                'work_system' => 'onsite',
                'apply_method' => 'whatsapp',
                'apply_contact' => '081234567890',
                'status' => JobStatus::Published,
                'published_at' => now(),
                'expires_at' => now()->addDays(14),
            ]);
        }

        $this->get('/loker')
            ->assertOk()
            ->assertSee('Space Iklan Tersedia')
            ->assertSee('Daftar Loker (Banner Atas)')
            ->assertSee('728 x 90 px')
            ->assertSee('Tengah Daftar Loker (In-Feed)')
            ->assertSee('728 x 120 px')
            ->assertSee('Sidebar Daftar Loker')
            ->assertSee('300 x 250 px');

        Setting::setValue('ad_slot_job_listing_top_enabled', false, 'ads', 'boolean');

        $this->get('/loker')
            ->assertOk()
            ->assertDontSee('Daftar Loker (Banner Atas)')
            ->assertSee('Tengah Daftar Loker (In-Feed)');

        Sponsor::query()->create([
            'name' => 'Kursus Komputer Jambi',
            'placement' => SponsorPlacement::JobListingInFeed,
            'destination_url' => 'https://example.com/kursus',
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(30),
            'status' => SponsorStatus::Active,
        ]);

        $this->get('/loker')
            ->assertOk()
            ->assertSee('Kursus Komputer Jambi')
            ->assertDontSee('Tengah Daftar Loker (In-Feed)');
    }
}
