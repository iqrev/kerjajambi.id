<?php

namespace Tests\Feature\Public;

use App\Enums\EducationLevel;
use App\Enums\JobType;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_expected_sections_without_lazy_loading(): void
    {
        $district = District::factory()->create(['name' => 'Telanaipura', 'slug' => 'telanaipura']);
        $category = JobCategory::factory()->create(['name' => 'Admin', 'slug' => 'admin']);
        $company = Company::factory()->create(['district_id' => $district->id]);

        Job::factory()->published()->featured()->verified()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $district->id,
            'title' => 'Admin Operasional Jambi',
        ]);

        Model::preventLazyLoading();

        try {
            $this->get('/')
                ->assertOk()
                ->assertSee('Temukan Pekerjaan di Jambi')
                ->assertSee('Lowongan Pilihan')
                ->assertSee('Lowongan Terbaru')
                ->assertSee('Admin Operasional Jambi');
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_directory_combines_filters_hides_non_active_and_undisclosed_salaries(): void
    {
        $telanai = District::factory()->create(['name' => 'Telanaipura', 'slug' => 'telanaipura']);
        $jelutung = District::factory()->create(['name' => 'Jelutung', 'slug' => 'jelutung']);
        $adminCat = JobCategory::factory()->create(['name' => 'Admin', 'slug' => 'admin']);
        $company = Company::factory()->create(['name' => 'PT Jambi Maju', 'district_id' => $telanai->id]);

        Job::factory()->published()->withSalary(3200000, 4200000)->create([
            'company_id' => $company->id,
            'category_id' => $adminCat->id,
            'district_id' => $telanai->id,
            'title' => 'Staf Admin Keuangan',
            'education' => EducationLevel::Sarjana,
            'job_type' => JobType::FullTime,
        ]);

        Job::factory()->published()->withoutSalary()->create([
            'company_id' => $company->id,
            'category_id' => $adminCat->id,
            'district_id' => $jelutung->id,
            'title' => 'Staf Admin Gaji Tertutup',
            'salary_min' => 5000000,
            'salary_max' => 6000000,
        ]);

        Job::factory()->pendingReview()->create([
            'company_id' => $company->id,
            'category_id' => $adminCat->id,
            'district_id' => $telanai->id,
            'title' => 'Lowongan Pending Tidak Tayang',
        ]);

        Job::factory()->expired()->create([
            'company_id' => $company->id,
            'category_id' => $adminCat->id,
            'district_id' => $telanai->id,
            'title' => 'Lowongan Expired Tidak Tayang',
        ]);

        Model::preventLazyLoading();

        try {
            $response = $this->get('/loker?q=Admin&district=telanaipura&category=admin&education=s1&job_type=full_time&salary_disclosed=1&sort=newest');

            $response->assertOk()
                ->assertSee('Staf Admin Keuangan')
                ->assertSee('Rp3.200.000 sampai Rp4.200.000')
                ->assertDontSee('Staf Admin Gaji Tertutup')
                ->assertDontSee('Lowongan Pending Tidak Tayang')
                ->assertDontSee('Lowongan Expired Tidak Tayang');

            $this->assertDatabaseHas('search_logs', [
                'query' => 'Admin',
                'results_count' => 1,
            ]);

            // Ensure undisclosed salary never appears on directory cards even without filter.
            $this->get('/loker?district=jelutung')
                ->assertOk()
                ->assertSee('Staf Admin Gaji Tertutup')
                ->assertDontSee('Rp5.000.000');
        } finally {
            Model::preventLazyLoading(false);
        }
    }

    public function test_pagination_preserves_query_string_and_empty_state_renders(): void
    {
        $district = District::factory()->create(['slug' => 'kota-baru']);
        $category = JobCategory::factory()->create(['slug' => 'retail']);
        $company = Company::factory()->create(['district_id' => $district->id]);

        Job::factory()->count(16)->published()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $district->id,
            'title' => 'Pramuniaga Toko Jambi',
        ]);

        $pageOne = $this->get('/loker?district=kota-baru&q=Pramuniaga');
        $pageOne->assertOk()
            ->assertSee('Menampilkan 16 lowongan')
            ->assertSee('district=kota-baru')
            ->assertSee('page=2');

        $this->get('/loker?q=posisi-tidak-mungkin-ada-xyz')
            ->assertOk()
            ->assertSee('Belum ada lowongan yang sesuai dengan pencarianmu.')
            ->assertSee('Hapus Filter');
    }

    public function test_category_page_shows_local_seo_intro_content(): void
    {
        $category = JobCategory::factory()->create([
            'name' => 'F&B / Kafe',
            'slug' => 'fnb-kafe',
            'intro_content' => 'Peluang kerja kafe dan kuliner di seluruh Kota Jambi.',
        ]);

        Job::factory()->published()->create([
            'category_id' => $category->id,
            'title' => 'Barista Telanaipura',
        ]);

        $this->get('/loker/kategori/fnb-kafe')
            ->assertOk()
            ->assertSee('Peluang kerja kafe dan kuliner di seluruh Kota Jambi.')
            ->assertSee('Barista Telanaipura');
    }
}
