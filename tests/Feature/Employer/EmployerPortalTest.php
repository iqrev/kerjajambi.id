<?php

namespace Tests\Feature\Employer;

use App\Enums\JobStatus;
use App\Livewire\Employer\EmployerJobForm;
use App\Models\District;
use App\Models\EmployerOrder;
use App\Models\JobCategory;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EmployerPortalTest extends TestCase
{
    use RefreshDatabase;

    private function seedMasterOptions(): array
    {
        $district = District::factory()->create(['name' => 'Telanaipura', 'slug' => 'telanaipura']);
        $category = JobCategory::factory()->create(['name' => 'Admin', 'slug' => 'admin']);
        $package = Package::factory()->create([
            'name' => 'Premium',
            'slug' => 'premium',
            'price' => 70000,
            'duration_days' => 30,
            'is_featured' => true,
        ]);

        return [$district, $category, $package];
    }

    public function test_five_step_wizard_preserves_state_validates_mime_and_creates_pending_job(): void
    {
        Storage::fake('public');
        [$district, $category, $package] = $this->seedMasterOptions();

        $fakePhpAsPng = UploadedFile::fake()->createWithContent('evil.png', '<?php echo "hello"; ?>');

        Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'CV Jambi Sejahtera')
            ->set('logo', $fakePhpAsPng)
            ->set('company_district_id', (string) $district->id)
            ->set('company_phone', '081274001122')
            ->set('company_email', 'hrd@jambisejahtera.id')
            ->set('company_address', 'Jl. Pattimura No. 10, Telanaipura')
            ->call('nextStep')
            ->assertHasErrors(['logo'])
            ->assertSet('step', 1);

        $validPng = UploadedFile::fake()->image('logo.png', 160, 160);

        $component = Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'CV Jambi Sejahtera')
            ->set('logo', $validPng)
            ->set('company_district_id', (string) $district->id)
            ->set('company_phone', '081274001122')
            ->set('company_email', 'hrd@jambisejahtera.id')
            ->set('company_address', 'Jl. Pattimura No. 10, Telanaipura')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->set('title', 'Staf Admin Penjualan')
            ->set('category_id', (string) $category->id)
            ->set('job_district_id', (string) $district->id)
            ->set('description', 'Mengelola pencatatan transaksi penjualan harian cabang Telanaipura.')
            ->set('requirements', 'Minimal lulusan SMA/SMK, teliti, dan mampu mengoperasikan Excel.')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 3)
            ->call('previousStep')
            ->assertSet('step', 2)
            ->assertSet('title', 'Staf Admin Penjualan')
            ->call('nextStep')
            ->assertSet('step', 3)
            ->set('apply_method', 'whatsapp')
            ->set('apply_contact', '081274001122')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 4)
            ->set('package_id', (string) $package->id)
            ->set('contact_name', 'Budi Santoso Rahasia')
            ->set('contact_email', 'budi.rahasia@example.com')
            ->set('contact_phone', '081299998888')
            ->set('terms_accepted', true)
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 5)
            ->call('submit')
            ->assertHasNoErrors();

        $order = EmployerOrder::query()->with(['job', 'company'])->firstOrFail();
        $component->assertRedirect(route('employer.success', ['code' => $order->tracking_code]));

        $this->assertSame(70000, $order->total_amount);
        $this->assertStringStartsWith('KJ-', $order->tracking_code);
        $this->assertStringStartsWith('INV-KJ-', $order->invoice_number);
        $this->assertSame(JobStatus::PendingReview, $order->job->status);
        $this->assertNotNull($order->company->logo);
        Storage::disk('public')->assertExists($order->company->logo);
    }

    public function test_success_tracking_and_invoice_hide_sender_pii_and_stream_pdf(): void
    {
        [$district, $category, $package] = $this->seedMasterOptions();

        Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'Toko Kopi Batanghari')
            ->set('company_district_id', (string) $district->id)
            ->set('company_phone', '081274002233')
            ->set('company_email', 'toko@batanghari.id')
            ->set('company_address', 'Jl. Sudirman No. 5, Kota Jambi')
            ->call('nextStep')
            ->set('title', 'Kasir Kafe Pagi')
            ->set('category_id', (string) $category->id)
            ->set('job_district_id', (string) $district->id)
            ->set('description', 'Melayani transaksi kasir dan menyiapkan minuman ringan di gerai.')
            ->set('requirements', 'Jujur, ramah, siap bekerja shift pagi.')
            ->call('nextStep')
            ->set('apply_method', 'whatsapp')
            ->set('apply_contact', '081274002233')
            ->call('nextStep')
            ->set('package_id', (string) $package->id)
            ->set('contact_name', 'Siti Rahasia')
            ->set('contact_email', 'siti.pribadi@example.com')
            ->set('contact_phone', '081377776666')
            ->set('terms_accepted', true)
            ->call('nextStep')
            ->call('submit');

        $order = EmployerOrder::query()->firstOrFail();

        $this->get('/pasang-loker/sukses?code='.$order->tracking_code)
            ->assertOk()
            ->assertSee($order->tracking_code)
            ->assertDontSee('Siti Rahasia')
            ->assertDontSee('siti.pribadi@example.com')
            ->assertDontSee('081377776666');

        $trackingResponse = $this->get('/tracking/'.$order->tracking_code);
        $trackingResponse->assertOk()
            ->assertSee($order->tracking_code)
            ->assertSee($order->invoice_number)
            ->assertSee('noindex, nofollow', false)
            ->assertDontSee('Siti Rahasia')
            ->assertDontSee('siti.pribadi@example.com')
            ->assertDontSee('081377776666');

        $invoiceResponse = $this->get('/tracking/'.$order->tracking_code.'/invoice');
        $invoiceResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $invoiceResponse->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', (string) $invoiceResponse->getContent());
    }

    public function test_employer_submission_rate_limit_blocks_sixth_request(): void
    {
        [$district, $category, $package] = $this->seedMasterOptions();

        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(EmployerJobForm::class)
                ->set('company_name', "Usaha Jambi {$i}")
                ->set('company_district_id', (string) $district->id)
                ->set('company_phone', '081274001100')
                ->set('company_email', "usaha{$i}@example.com")
                ->set('company_address', 'Kota Jambi')
                ->set('title', "Posisi Staf {$i}")
                ->set('category_id', (string) $category->id)
                ->set('job_district_id', (string) $district->id)
                ->set('description', 'Membantu operasional harian perusahaan di wilayah Kota Jambi.')
                ->set('requirements', 'Minimal lulusan SMA/SMK dan komunikatif.')
                ->set('apply_method', 'whatsapp')
                ->set('apply_contact', '081274001100')
                ->set('package_id', (string) $package->id)
                ->set('contact_name', 'Pengirim')
                ->set('contact_email', 'pengirim@example.com')
                ->set('contact_phone', '081274001100')
                ->set('terms_accepted', true)
                ->call('submit')
                ->assertHasNoErrors();
        }

        Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'Usaha Jambi 6')
            ->set('company_district_id', (string) $district->id)
            ->set('company_phone', '081274001100')
            ->set('company_email', 'usaha6@example.com')
            ->set('company_address', 'Kota Jambi')
            ->set('title', 'Posisi Staf 6')
            ->set('category_id', (string) $category->id)
            ->set('job_district_id', (string) $district->id)
            ->set('description', 'Membantu operasional harian perusahaan di wilayah Kota Jambi.')
            ->set('requirements', 'Minimal lulusan SMA/SMK dan komunikatif.')
            ->set('apply_method', 'whatsapp')
            ->set('apply_contact', '081274001100')
            ->set('package_id', (string) $package->id)
            ->set('contact_name', 'Pengirim')
            ->set('contact_email', 'pengirim@example.com')
            ->set('contact_phone', '081274001100')
            ->set('terms_accepted', true)
            ->call('submit')
            ->assertHasErrors(['rate_limit']);

        $this->assertDatabaseCount('employer_orders', 5);
    }
}
