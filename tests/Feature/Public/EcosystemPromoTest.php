<?php

namespace Tests\Feature\Public;

use App\Enums\JobStatus;
use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use App\Models\Company;
use App\Models\District;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Package;
use App\Models\Setting;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\JobCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcosystemPromoTest extends TestCase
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

    private function createOrder(?string $companyWebsite = null, int $totalAmount = 70000): EmployerOrder
    {
        $district = District::query()->firstOrFail();
        $category = JobCategory::query()->firstOrFail();

        $package = Package::query()->create([
            'name' => $totalAmount > 0 ? 'Featured 14 Hari' : 'Reguler Gratis',
            'slug' => $totalAmount > 0 ? 'featured-14' : 'reguler-gratis',
            'price' => $totalAmount,
            'duration_days' => 14,
            'is_featured' => $totalAmount > 0,
            'is_active' => true,
        ]);

        $company = Company::query()->create([
            'name' => 'PT Uji Website Jambi',
            'slug' => 'pt-uji-website-jambi-'.uniqid(),
            'district_id' => $district->id,
            'address' => 'Jl. Jenderal Sudirman No. 10',
            'website' => $companyWebsite,
        ]);

        $job = Job::query()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'district_id' => $district->id,
            'title' => 'Admin Operasional',
            'slug' => 'admin-operasional-'.uniqid(),
            'description' => 'Mengelola administrasi harian.',
            'job_type' => 'full_time',
            'work_system' => 'onsite',
            'apply_method' => 'whatsapp',
            'apply_contact' => '081274001234',
            'status' => JobStatus::PendingReview,
        ]);

        return EmployerOrder::query()->create([
            'tracking_code' => 'KJ-'.strtoupper(substr(uniqid(), -6)),
            'invoice_number' => 'INV-KJ-'.strtoupper(substr(uniqid(), -6)),
            'company_id' => $company->id,
            'job_id' => $job->id,
            'package_id' => $package->id,
            'total_amount' => $totalAmount,
            'payment_status' => $totalAmount > 0 ? PaymentStatus::Pending : PaymentStatus::Paid,
            'moderation_status' => ModerationStatus::PendingReview,
            'contact_name' => 'Nama Rahasia',
            'contact_email' => 'rahasia@uji.id',
            'contact_phone' => '081299990000',
        ]);
    }

    public function test_employer_pages_footer_and_about_render_utm_promo_links_and_toggle(): void
    {
        $orderWithoutWebsite = $this->createOrder(null, 70000);

        $this->get('/')
            ->assertOk()
            ->assertSee('utm_content=footer', false);

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('utm_content=about_page', false);

        $this->get('/pasang-loker')
            ->assertOk()
            ->assertSee('utm_content=employer_create', false);

        $this->get('/pasang-loker/sukses?code='.$orderWithoutWebsite->tracking_code)
            ->assertOk()
            ->assertSee('Perusahaan Belum Punya Website Resmi?')
            ->assertSee('utm_content=employer_success', false)
            ->assertSee($orderWithoutWebsite->invoice_number)
            ->assertDontSee('Nama Rahasia');

        $this->get('/tracking/'.$orderWithoutWebsite->tracking_code)
            ->assertOk()
            ->assertSee('Perusahaan Belum Punya Website Resmi?')
            ->assertSee('utm_content=employer_tracking', false)
            ->assertDontSee('Nama Rahasia');

        $this->get('/tracking/'.$orderWithoutWebsite->tracking_code.'/invoice')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $orderWithWebsite = $this->createOrder('https://perusahaanjambi.co.id', 0);

        $this->get('/tracking/'.$orderWithWebsite->tracking_code)
            ->assertOk()
            ->assertSee('Butuh Pembaruan Website atau Sistem Usaha?');

        Setting::setValue('ecosystem_promo_enabled', false, 'ecosystem', 'boolean');

        $this->get('/tracking/'.$orderWithoutWebsite->tracking_code)
            ->assertOk()
            ->assertDontSee('Layanan WebsiteJambi')
            ->assertDontSee('utm_content=employer_tracking', false);
    }
}
