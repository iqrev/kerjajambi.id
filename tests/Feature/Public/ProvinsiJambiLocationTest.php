<?php

namespace Tests\Feature\Public;

use App\Livewire\Employer\EmployerJobForm;
use App\Models\Company;
use App\Models\District;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Package;
use Database\Seeders\DistrictSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProvinsiJambiLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_district_seeder_covers_all_11_regencies_and_cities_idempotently(): void
    {
        $this->seed(DistrictSeeder::class);
        $this->seed(DistrictSeeder::class);

        $this->assertSame(11, District::query()->distinct('city_slug')->count('city_slug'));
        $this->assertSame(144, District::query()->count());

        $this->assertDatabaseHas('districts', [
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);
        $this->assertDatabaseHas('districts', [
            'slug' => 'mendalo-jambi-luar-kota',
            'city' => 'Kabupaten Muaro Jambi',
            'city_slug' => 'kabupaten-muaro-jambi',
        ]);
        $this->assertDatabaseHas('districts', [
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $this->assertDatabaseHas('districts', [
            'slug' => 'sungai-penuh',
            'city' => 'Kota Sungai Penuh',
            'city_slug' => 'kota-sungai-penuh',
        ]);
    }

    public function test_directory_filters_by_city_district_and_searches_village_or_regency(): void
    {
        $pasarBungo = District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $rimboTengah = District::factory()->create([
            'name' => 'Rimbo Tengah',
            'slug' => 'rimbo-tengah',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $telanai = District::factory()->create([
            'name' => 'Telanaipura',
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);

        $category = JobCategory::factory()->create(['name' => 'Retail & Kasir', 'slug' => 'retail-kasir']);
        $companyBungo = Company::factory()->create(['district_id' => $pasarBungo->id]);
        $companyJambi = Company::factory()->create(['district_id' => $telanai->id]);

        Job::factory()->published()->create([
            'company_id' => $companyBungo->id,
            'category_id' => $category->id,
            'district_id' => $pasarBungo->id,
            'title' => 'Kasir Toko Bungo',
            'village' => 'Bungo Barat',
            'address' => 'Jl. Lintas Sumatera KM 2',
        ]);

        Job::factory()->published()->create([
            'company_id' => $companyBungo->id,
            'category_id' => $category->id,
            'district_id' => $rimboTengah->id,
            'title' => 'Admin Rimbo Tengah',
            'village' => 'Cadika',
        ]);

        Job::factory()->published()->create([
            'company_id' => $companyJambi->id,
            'category_id' => $category->id,
            'district_id' => $telanai->id,
            'title' => 'Staff Telanaipura',
            'village' => 'Selamat',
        ]);

        $this->get('/loker?city=kabupaten-bungo')
            ->assertOk()
            ->assertSee('Kasir Toko Bungo')
            ->assertSee('Admin Rimbo Tengah')
            ->assertDontSee('Staff Telanaipura');

        $this->get('/loker?city=kabupaten-bungo&district=pasar-muara-bungo')
            ->assertOk()
            ->assertSee('Kasir Toko Bungo')
            ->assertDontSee('Admin Rimbo Tengah')
            ->assertDontSee('Staff Telanaipura');

        $this->get('/loker?q=Bungo Barat')
            ->assertOk()
            ->assertSee('Kasir Toko Bungo')
            ->assertDontSee('Staff Telanaipura');

        $this->get('/loker?q=Kabupaten Bungo')
            ->assertOk()
            ->assertSee('Kasir Toko Bungo')
            ->assertSee('Admin Rimbo Tengah')
            ->assertDontSee('Staff Telanaipura');
    }

    public function test_job_detail_renders_full_location_google_maps_and_json_ld(): void
    {
        $district = District::factory()->create([
            'name' => 'Muara Bulian',
            'slug' => 'muara-bulian',
            'city' => 'Kabupaten Batanghari',
            'city_slug' => 'kabupaten-batanghari',
        ]);
        $category = JobCategory::factory()->create(['name' => 'Logistik', 'slug' => 'logistik']);
        $company = Company::factory()->create([
            'name' => 'CV Batanghari Logistik',
            'district_id' => $district->id,
            'village' => 'Rengas Condong',
        ]);

        $job = Job::factory()->published()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $district->id,
            'title' => 'Admin Gudang Batanghari',
            'slug' => 'admin-gudang-batanghari-test',
            'village' => 'Rengas Condong',
            'address' => 'Jl. Jenderal Sudirman No. 45',
            'map_url' => 'https://maps.google.com/?q=-1.7073,103.2713',
        ]);

        $response = $this->get('/loker/'.$job->slug);

        $response->assertOk()
            ->assertSee('Lokasi Penempatan Lengkap')
            ->assertSee('Kabupaten/Kota:')
            ->assertSee('Kabupaten Batanghari')
            ->assertSee('Kecamatan:')
            ->assertSee('Muara Bulian')
            ->assertSee('Kelurahan/Desa:')
            ->assertSee('Rengas Condong')
            ->assertSee('Jl. Jenderal Sudirman No. 45, Kel./Desa Rengas Condong, Kec. Muara Bulian, Kabupaten Batanghari')
            ->assertSee('Buka di Google Maps')
            ->assertSee('https://maps.google.com/?q=-1.7073,103.2713', false)
            ->assertSee('"addressLocality":"Muara Bulian, Kabupaten Batanghari"', false)
            ->assertSee('"streetAddress":"Jl. Jenderal Sudirman No. 45, Kel./Desa Rengas Condong"', false);

        $unsafeJob = Job::factory()->make(['map_url' => 'javascript:alert(1)']);
        $this->assertNull($unsafeJob->safeMapUrl());
    }

    public function test_employer_job_form_persists_detailed_location_and_rejects_unsafe_map_url(): void
    {
        $kotaDistrict = District::factory()->create([
            'name' => 'Telanaipura',
            'slug' => 'telanaipura',
            'city' => 'Kota Jambi',
            'city_slug' => 'kota-jambi',
        ]);
        $bungoDistrict = District::factory()->create([
            'name' => 'Pasar Muara Bungo',
            'slug' => 'pasar-muara-bungo',
            'city' => 'Kabupaten Bungo',
            'city_slug' => 'kabupaten-bungo',
        ]);
        $category = JobCategory::factory()->create(['name' => 'Operasional', 'slug' => 'operasional']);
        $package = Package::factory()->create([
            'name' => 'Gratis',
            'slug' => 'gratis',
            'price' => 0,
            'duration_days' => 14,
            'is_featured' => false,
        ]);

        Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'PT Jambi Sejahtera')
            ->set('company_city_slug', 'kota-jambi')
            ->set('company_district_id', (string) $kotaDistrict->id)
            ->set('company_village', 'Pematang Sulur')
            ->set('company_phone', '081234567890')
            ->set('company_email', 'hrd@jambisejahtera.id')
            ->set('company_address', 'Jl. Pattimura No. 10')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->assertSet('job_city_slug', 'kota-jambi')
            ->assertSet('job_district_id', (string) $kotaDistrict->id)
            ->assertSet('job_village', 'Pematang Sulur')
            ->assertSet('job_address', 'Jl. Pattimura No. 10')
            ->set('title', 'Kepala Gudang Cabang Bungo')
            ->set('category_id', (string) $category->id)
            ->set('job_city_slug', 'kabupaten-bungo')
            ->set('job_district_id', (string) $bungoDistrict->id)
            ->set('job_village', 'Bungo Timur')
            ->set('job_address', 'Jl. Lintas Bungo No. 88, Dekat Terminal')
            ->set('map_url', 'javascript:alert(1)')
            ->set('description', 'Mengelola operasional gudang dan stok barang cabang Kabupaten Bungo.')
            ->set('requirements', 'Minimal D3 dan pengalaman logistik minimal 1 tahun.')
            ->call('nextStep')
            ->assertHasErrors(['map_url'])
            ->set('map_url', 'https://maps.app.goo.gl/bungo88')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 3)
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 4)
            ->set('package_id', (string) $package->id)
            ->set('contact_name', 'Budi Santoso')
            ->set('terms_accepted', true)
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 5)
            ->call('submit')
            ->assertHasNoErrors();

        $order = EmployerOrder::query()->with(['company', 'job'])->firstOrFail();

        $this->assertSame('Pematang Sulur', $order->company->village);
        $this->assertSame($bungoDistrict->id, $order->job->district_id);
        $this->assertSame('Bungo Timur', $order->job->village);
        $this->assertSame('Jl. Lintas Bungo No. 88, Dekat Terminal', $order->job->address);
        $this->assertSame('https://maps.app.goo.gl/bungo88', $order->job->map_url);

        $this->get('/pasang-loker')
            ->assertOk()
            ->assertSee('role="combobox"', false)
            ->assertSee('id="company_city_slug"', false)
            ->assertSee('id="company_district_id"', false)
            ->assertSee('Ketik atau pilih kabupaten / kota...')
            ->assertSee('Ketik nama kecamatan...');
    }
}
