<?php

namespace Tests\Feature\Jobs;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\ModerationStatus;
use App\Enums\PaymentStatus;
use App\Enums\WorkSystem;
use App\Filament\Resources\EmployerOrders\Pages\ManageEmployerOrders;
use App\Filament\Resources\Jobs\Pages\ManageJobs;
use App\Livewire\Employer\EmployerJobForm;
use App\Models\Company;
use App\Models\District;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use App\Services\Job\JobPublishingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PostLokerEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_employer_post_to_admin_verify_and_publish_appears_publicly(): void
    {
        $district = District::factory()->create(['name' => 'Telanaipura', 'slug' => 'telanaipura']);
        $category = JobCategory::factory()->create(['name' => 'F&B / Kafe', 'slug' => 'fnb-kafe']);
        $package = Package::factory()->create([
            'name' => 'Premium',
            'slug' => 'premium',
            'price' => 70000,
            'duration_days' => 30,
            'is_featured' => true,
        ]);
        $admin = User::factory()->admin()->create();

        // 1. Employer fills 5 steps (verifying automatic pre-fills across steps)
        Livewire::test(EmployerJobForm::class)
            ->set('company_name', 'Kedai Kopi Sipin')
            ->set('company_district_id', (string) $district->id)
            ->set('company_phone', '081274005566')
            ->set('company_email', 'halo@kopisipin.id')
            ->set('company_address', 'Jl. Slamet Riyadi No. 15, Telanaipura')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 2)
            ->assertSet('job_district_id', (string) $district->id)
            ->set('title', 'Barista Shift Siang')
            ->set('category_id', (string) $category->id)
            ->set('description', 'Menyiapkan pesanan kopi, menjaga kebersihan area bar, dan melayani pelanggan.')
            ->set('requirements', 'Pengalaman minimal 6 bulan atau lulusan pelatihan barista.')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 3)
            ->assertSet('apply_contact', '081274005566')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 4)
            ->assertSet('contact_email', 'halo@kopisipin.id')
            ->assertSet('contact_phone', '081274005566')
            ->set('package_id', (string) $package->id)
            ->set('contact_name', 'Andi Pratama')
            ->set('terms_accepted', true)
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('step', 5)
            ->call('submit')
            ->assertHasNoErrors();

        $order = EmployerOrder::query()->with(['job', 'company'])->firstOrFail();
        $job = $order->job;

        // 2. Job must stay pending_review and hidden from public
        $this->assertSame(JobStatus::PendingReview, $job->status);
        $this->get('/loker')->assertOk()->assertDontSee('Barista Shift Siang');
        $this->get('/loker/'.$job->slug)->assertNotFound();

        // 3. Admin marks payment as paid manually (must NOT auto-publish job)
        Livewire::actingAs($admin)
            ->test(ManageEmployerOrders::class)
            ->callTableAction('mark_paid_manual', $order);

        $order->refresh();
        $payment = Payment::query()->where('order_id', $order->id)->firstOrFail();

        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(PaymentStatus::Paid, $payment->status);
        $this->assertSame(JobStatus::PendingReview, $job->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'employer_order.marked_paid_manual',
            'model_id' => $order->id,
        ]);

        // 4. Admin approves and publishes job -> appears publicly with featured status
        app(JobPublishingService::class)->approveAndPublish($job, $admin);

        $job->refresh();
        $this->assertSame(JobStatus::Published, $job->status);
        $this->assertTrue($job->is_featured);
        $this->assertSame(ModerationStatus::Approved, $order->fresh()->moderation_status);

        $this->get('/')->assertOk()->assertSee('Barista Shift Siang');
        $this->get('/loker')->assertOk()->assertSee('Barista Shift Siang');
        $this->get('/loker/'.$job->slug)->assertOk()->assertSee('Barista Shift Siang');
        $this->get('/tracking/'.$order->tracking_code)
            ->assertOk()
            ->assertSee('Disetujui dan Tayang')
            ->assertSee('Lihat Lowongan Tayang');
    }

    public function test_admin_can_post_job_directly_from_filament_and_view_publicly(): void
    {
        $admin = User::factory()->admin()->create();
        $district = District::factory()->create(['name' => 'Jambi Selatan', 'slug' => 'jambi-selatan']);
        $category = JobCategory::factory()->create(['name' => 'Admin', 'slug' => 'admin']);
        $company = Company::factory()->create(['name' => 'CV Sinar Jambi', 'district_id' => $district->id]);

        Livewire::actingAs($admin)
            ->test(ManageJobs::class)
            ->callAction('create', [
                'company_id' => $company->id,
                'category_id' => $category->id,
                'district_id' => $district->id,
                'title' => 'Staff Admin Gudang Pusat',
                'slug' => 'staff-admin-gudang-pusat',
                'vacancies' => 2,
                'education' => EducationLevel::SmaSmk->value,
                'job_type' => JobType::FullTime->value,
                'work_system' => WorkSystem::Onsite->value,
                'working_hours' => 'Senin sampai Sabtu, 08:00 sampai 16:30 WIB',
                'description' => 'Mengelola pencatatan stok barang masuk dan keluar di gudang Jambi Selatan.',
                'requirements' => 'Teliti, menguasai Excel, minimal lulusan SMA/SMK.',
                'salary_disclosed' => true,
                'salary_min' => 3000000,
                'salary_max' => 3500000,
                'apply_method' => ApplyMethod::Whatsapp->value,
                'apply_contact' => '081274009988',
                'status' => JobStatus::Published->value,
                'source_type' => JobSourceType::Manual->value,
                'is_verified' => true,
                'is_featured' => false,
                'is_urgent' => false,
            ])
            ->assertHasNoActionErrors();

        $job = Job::query()->where('slug', 'staff-admin-gudang-pusat')->firstOrFail();

        $this->assertSame($admin->id, $job->created_by);
        $this->assertNotNull($job->published_at);
        $this->assertNotNull($job->verified_at);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'job.created_admin',
            'model_id' => $job->id,
        ]);

        $this->get('/loker/staff-admin-gudang-pusat')
            ->assertOk()
            ->assertSee('Staff Admin Gudang Pusat')
            ->assertSee('CV Sinar Jambi')
            ->assertSee('Rp3.000.000 sampai Rp3.500.000');
    }
}
