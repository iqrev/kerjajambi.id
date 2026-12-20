<?php

namespace App\Livewire\Employer;

use App\Enums\ApplyMethod;
use App\Enums\EducationLevel;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Package;
use App\Services\Analytics\AnalyticsService;
use App\Services\Payment\EmployerOrderService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class EmployerJobForm extends Component
{
    use WithFileUploads;

    public int $step = 1;

    public ?int $existing_company_id = null;

    public ?string $existing_logo_path = null;

    // Step 1: Perusahaan
    public string $company_name = '';

    /** @var TemporaryUploadedFile|null */
    public $logo = null;

    public string $company_address = '';

    public string $company_city_slug = '';

    public string $company_district_id = '';

    public string $company_village = '';

    public string $company_phone = '';

    public string $company_email = '';

    public string $company_website = '';

    public string $company_instagram = '';

    public string $company_description = '';

    // Step 2: Lowongan
    public string $title = '';

    public string $category_id = '';

    public string $job_city_slug = '';

    public string $job_district_id = '';

    public string $job_village = '';

    public string $job_address = '';

    public string $map_url = '';

    public int $vacancies = 1;

    public string $description = '';

    public string $responsibilities = '';

    public string $requirements = '';

    public string $education = 'sma_smk';

    public string $job_type = 'full_time';

    public string $work_system = 'onsite';

    public string $working_hours = '';

    public bool $salary_disclosed = false;

    public string $salary_min = '';

    public string $salary_max = '';

    public string $expires_at = '';

    // Step 3: Lamaran
    public string $apply_method = 'whatsapp';

    public string $apply_contact = '';

    public string $apply_url = '';

    public string $apply_instructions = '';

    // Step 4: Paket & Kontak
    public string $package_id = '';

    public string $contact_name = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public bool $terms_accepted = false;

    // Honeypot
    public string $website_hp = '';

    public function mount(): void
    {
        $defaultPackage = Package::query()->active()->first();
        if ($defaultPackage) {
            $this->package_id = (string) $defaultPackage->id;
        }
        $this->expires_at = now()->addDays(30)->format('Y-m-d');

        $user = Auth::user();
        if ($user && $user->isEmployer() && ($company = $user->company()->with('district')->first())) {
            $this->existing_company_id = $company->id;
            $this->existing_logo_path = $company->logo;
            $this->company_name = $company->name;
            $this->company_address = (string) ($company->address ?? '');
            $this->company_district_id = (string) ($company->district_id ?? '');
            $this->company_city_slug = (string) ($company->district?->city_slug ?? '');
            $this->company_village = (string) ($company->village ?? '');
            $this->company_phone = (string) ($company->phone ?? '');
            $this->company_email = (string) ($company->email ?? $user->email);
            $this->company_website = (string) ($company->website ?? '');
            $this->company_instagram = (string) ($company->instagram ?? '');
            $this->company_description = (string) ($company->description ?? '');
            $this->contact_name = $user->name;
            $this->contact_email = $user->email;
            $this->contact_phone = (string) ($company->phone ?? '');

            $duplicateId = request()->integer('duplicate');
            if ($duplicateId > 0) {
                $sourceJob = Job::query()
                    ->with('district')
                    ->where('id', $duplicateId)
                    ->where('company_id', $company->id)
                    ->first();

                if ($sourceJob) {
                    $this->title = $sourceJob->title;
                    $this->category_id = (string) $sourceJob->category_id;
                    $this->job_district_id = (string) $sourceJob->district_id;
                    $this->job_city_slug = (string) ($sourceJob->district?->city_slug ?? '');
                    $this->job_village = (string) ($sourceJob->village ?? '');
                    $this->job_address = (string) ($sourceJob->address ?? '');
                    $this->vacancies = (int) ($sourceJob->vacancies ?? 1);
                    $this->description = (string) $sourceJob->description;
                    $this->responsibilities = (string) ($sourceJob->responsibilities ?? '');
                    $this->requirements = (string) ($sourceJob->requirements ?? '');
                    $this->education = (string) ($sourceJob->education?->value ?? '');
                    $this->job_type = (string) ($sourceJob->job_type?->value ?? 'full_time');
                    $this->work_system = (string) ($sourceJob->work_system?->value ?? 'onsite');
                    $this->working_hours = (string) ($sourceJob->working_hours ?? '');
                    $this->salary_disclosed = (bool) $sourceJob->salary_disclosed;
                    $this->salary_min = $sourceJob->salary_min ? (string) $sourceJob->salary_min : '';
                    $this->salary_max = $sourceJob->salary_max ? (string) $sourceJob->salary_max : '';
                    $this->apply_method = (string) ($sourceJob->apply_method?->value ?? 'whatsapp');
                    $this->apply_contact = (string) ($sourceJob->apply_contact ?? '');
                    $this->apply_url = (string) ($sourceJob->apply_url ?? '');
                    $this->apply_instructions = (string) ($sourceJob->apply_instructions ?? '');
                }
            }
        }
    }

    public function updatedLogo(EmployerOrderService $orderService): void
    {
        $this->resetErrorBag('logo');

        if ($this->logo) {
            $orderService->assertValidLogo($this->logo);
        }
    }

    public function updatedCompanyCitySlug(): void
    {
        $this->company_district_id = '';
    }

    public function updatedJobCitySlug(): void
    {
        $this->job_district_id = '';
    }

    public function nextStep(EmployerOrderService $orderService): void
    {
        $this->validateCurrentStep($orderService);

        if ($this->step === 1) {
            if ($this->job_city_slug === '') {
                $this->job_city_slug = $this->company_city_slug;
            }
            if ($this->job_district_id === '') {
                $this->job_district_id = $this->company_district_id;
            }
            if ($this->job_village === '') {
                $this->job_village = $this->company_village;
            }
            if ($this->job_address === '') {
                $this->job_address = $this->company_address;
            }
        }

        if ($this->step === 2 && $this->apply_contact === '') {
            $this->apply_contact = $this->apply_method === ApplyMethod::Email->value
                ? $this->company_email
                : $this->company_phone;
        }

        if ($this->step === 3) {
            if ($this->contact_email === '') {
                $this->contact_email = $this->company_email;
            }
            if ($this->contact_phone === '') {
                $this->contact_phone = $this->company_phone;
            }
        }

        if ($this->step < 5) {
            $this->step++;
        }
    }

    public function previousStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function goToStep(int $target): void
    {
        if ($target >= 1 && $target < $this->step) {
            $this->step = $target;
        }
    }

    public function submit(EmployerOrderService $orderService, AnalyticsService $analyticsService): mixed
    {
        if (trim($this->website_hp) !== '') {
            return redirect()->route('home');
        }

        $ipHash = $analyticsService->hashValue(request()->ip() ?: 'unknown');
        $rateKey = 'employer-post:'.$ipHash;
        $maxPerHour = (int) config('kerjajambi.rate_limits.employer_post_per_hour', 5);

        if (RateLimiter::tooManyAttempts($rateKey, $maxPerHour)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($rateKey) / 60));
            $this->addError('rate_limit', "Batas pengiriman lowongan tercapai. Coba lagi dalam {$minutes} menit.");

            return null;
        }

        for ($s = 1; $s <= 4; $s++) {
            $this->validateStep($s, $orderService);
        }

        $result = $orderService->createOrder([
            'company_id' => $this->existing_company_id,
            'company_name' => $this->company_name,
            'company_address' => $this->company_address,
            'company_district_id' => $this->company_district_id,
            'company_village' => $this->company_village,
            'company_phone' => $this->company_phone,
            'company_email' => $this->company_email,
            'company_website' => $this->company_website,
            'company_instagram' => $this->company_instagram,
            'company_description' => $this->company_description,
            'title' => $this->title,
            'category_id' => $this->category_id,
            'job_district_id' => $this->job_district_id !== '' ? $this->job_district_id : $this->company_district_id,
            'job_village' => $this->job_village !== '' ? $this->job_village : $this->company_village,
            'job_address' => $this->job_address !== '' ? $this->job_address : $this->company_address,
            'map_url' => $this->map_url,
            'vacancies' => $this->vacancies,
            'description' => $this->description,
            'responsibilities' => $this->responsibilities,
            'requirements' => $this->requirements,
            'education' => $this->education,
            'job_type' => $this->job_type,
            'work_system' => $this->work_system,
            'working_hours' => $this->working_hours,
            'salary_disclosed' => $this->salary_disclosed,
            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,
            'expires_at' => $this->expires_at,
            'apply_method' => $this->apply_method,
            'apply_contact' => $this->apply_contact,
            'apply_url' => $this->apply_url,
            'apply_instructions' => $this->apply_instructions,
            'package_id' => $this->package_id,
            'contact_name' => $this->contact_name,
            'contact_email' => $this->contact_email,
            'contact_phone' => $this->contact_phone,
        ], $this->logo);

        RateLimiter::hit($rateKey, 3600);

        if (! empty($result['payment_url'])) {
            session()->flash('payment_url', $result['payment_url']);
        }

        return redirect()->route('employer.success', [
            'code' => $result['order']->tracking_code,
        ]);
    }

    private function validateCurrentStep(EmployerOrderService $orderService): void
    {
        $this->validateStep($this->step, $orderService);
    }

    private function validateStep(int $stepNumber, EmployerOrderService $orderService): void
    {
        if ($stepNumber === 1) {
            $this->validate([
                'company_name' => ['required', 'string', 'min:2', 'max:150'],
                'logo' => ['nullable', 'file', 'max:2048'],
                'company_address' => ['required', 'string', 'min:5', 'max:500'],
                'company_district_id' => ['required', 'exists:districts,id'],
                'company_village' => ['nullable', 'string', 'max:150'],
                'company_phone' => ['required', 'string', 'min:8', 'max:30'],
                'company_email' => ['required', 'email', 'max:150'],
                'company_website' => ['nullable', 'url', 'max:255'],
                'company_instagram' => ['nullable', 'string', 'max:100'],
                'company_description' => ['nullable', 'string', 'max:1000'],
            ], [
                'company_name.required' => 'Nama perusahaan wajib diisi.',
                'company_address.required' => 'Alamat perusahaan wajib diisi.',
                'company_district_id.required' => 'Pilih kecamatan lokasi perusahaan.',
                'company_phone.required' => 'Nomor WhatsApp perusahaan wajib diisi.',
                'company_email.required' => 'Email perusahaan wajib diisi.',
                'company_email.email' => 'Format email perusahaan tidak valid.',
                'company_website.url' => 'URL website harus diawali http:// atau https://.',
            ]);

            if ($this->logo) {
                $orderService->assertValidLogo($this->logo);
            }

            return;
        }

        if ($stepNumber === 2) {
            $this->validate([
                'title' => ['required', 'string', 'min:3', 'max:150'],
                'category_id' => ['required', 'exists:job_categories,id'],
                'job_district_id' => ['required', 'exists:districts,id'],
                'job_village' => ['nullable', 'string', 'max:150'],
                'job_address' => ['nullable', 'string', 'max:500'],
                'map_url' => ['nullable', 'url', 'starts_with:http://,https://', 'max:255'],
                'vacancies' => ['required', 'integer', 'min:1', 'max:100'],
                'description' => ['required', 'string', 'min:20', 'max:5000'],
                'responsibilities' => ['nullable', 'string', 'max:3000'],
                'requirements' => ['required', 'string', 'min:10', 'max:3000'],
                'education' => ['required', Rule::enum(EducationLevel::class)],
                'job_type' => ['required', Rule::enum(JobType::class)],
                'work_system' => ['required', Rule::enum(WorkSystem::class)],
                'working_hours' => ['nullable', 'string', 'max:150'],
                'salary_disclosed' => ['boolean'],
                'salary_min' => ['nullable', 'integer', 'min:0'],
                'salary_max' => ['nullable', 'integer', 'gte:salary_min'],
                'expires_at' => ['required', 'date', 'after:today'],
            ], [
                'title.required' => 'Nama posisi wajib diisi.',
                'category_id.required' => 'Pilih kategori pekerjaan.',
                'job_district_id.required' => 'Pilih kecamatan penempatan.',
                'description.required' => 'Deskripsi pekerjaan wajib diisi.',
                'description.min' => 'Deskripsi minimal 20 karakter.',
                'requirements.required' => 'Kualifikasi pelamar wajib diisi.',
                'salary_max.gte' => 'Gaji maksimal harus lebih besar atau sama dengan gaji minimal.',
                'expires_at.after' => 'Batas lamaran harus setelah hari ini.',
            ]);

            return;
        }

        if ($stepNumber === 3) {
            $rules = [
                'apply_method' => ['required', Rule::enum(ApplyMethod::class)],
                'apply_instructions' => ['nullable', 'string', 'max:1000'],
            ];

            if ($this->apply_method === ApplyMethod::Whatsapp->value) {
                $rules['apply_contact'] = ['required', 'string', 'min:8', 'max:30'];
            } elseif ($this->apply_method === ApplyMethod::Email->value) {
                $rules['apply_contact'] = ['required', 'email', 'max:150'];
            } else {
                $rules['apply_url'] = ['required', 'url', 'starts_with:http://,https://', 'max:255'];
            }

            $this->validate($rules, [
                'apply_contact.required' => 'Kontak penerima lamaran wajib diisi.',
                'apply_contact.email' => 'Format email penerima lamaran tidak valid.',
                'apply_url.required' => 'URL tautan lamaran wajib diisi.',
                'apply_url.url' => 'Format URL tautan lamaran tidak valid.',
                'apply_url.starts_with' => 'URL harus diawali http:// atau https://.',
            ]);

            return;
        }

        if ($stepNumber === 4) {
            $this->validate([
                'package_id' => ['required', Rule::exists('packages', 'id')->where('is_active', true)],
                'contact_name' => ['required', 'string', 'min:2', 'max:150'],
                'contact_email' => ['required', 'email', 'max:150'],
                'contact_phone' => ['required', 'string', 'min:8', 'max:30'],
                'terms_accepted' => ['accepted'],
            ], [
                'package_id.required' => 'Pilih paket pemasangan lowongan.',
                'contact_name.required' => 'Nama penanggung jawab wajib diisi.',
                'contact_email.required' => 'Email penanggung jawab wajib diisi.',
                'contact_phone.required' => 'Nomor WhatsApp penanggung jawab wajib diisi.',
                'terms_accepted.accepted' => 'Kamu harus menyetujui ketentuan layanan KerjaJambi.',
            ]);
        }
    }

    public function render(): View
    {
        $allDistricts = District::query()
            ->active()
            ->orderBy('name')
            ->get()
            ->sortBy(fn (District $d): string => District::citySortKey($d->city).'|'.$d->name)
            ->values();

        $companyDistricts = $this->company_city_slug !== ''
            ? $allDistricts->where('city_slug', $this->company_city_slug)->values()
            : $allDistricts;

        $jobDistricts = $this->job_city_slug !== ''
            ? $allDistricts->where('city_slug', $this->job_city_slug)->values()
            : $allDistricts;

        $categories = JobCategory::query()->active()->get();
        $packages = Package::query()->active()->get();

        $selectedPackage = $packages->firstWhere('id', (int) $this->package_id);
        $selectedCategory = $categories->firstWhere('id', (int) $this->category_id);
        $selectedDistrict = $allDistricts->firstWhere('id', (int) $this->job_district_id);

        $cities = District::cityOptions();
        $cityOptionsList = collect($cities)
            ->map(fn (string $name, string $slug): array => [
                'value' => $slug,
                'label' => $name,
                'sublabel' => 'Provinsi Jambi',
            ])
            ->values()
            ->all();

        $companyDistrictOptions = $companyDistricts
            ->map(fn (District $d): array => [
                'value' => (string) $d->id,
                'label' => $d->name,
                'sublabel' => $this->company_city_slug === '' ? $d->city : null,
            ])
            ->values()
            ->all();

        $jobDistrictOptions = $jobDistricts
            ->map(fn (District $d): array => [
                'value' => (string) $d->id,
                'label' => $d->name,
                'sublabel' => $this->job_city_slug === '' ? $d->city : null,
            ])
            ->values()
            ->all();

        return view('livewire.employer.employer-job-form', [
            'cities' => $cities,
            'cityOptionsList' => $cityOptionsList,
            'districts' => $allDistricts,
            'companyDistricts' => $companyDistricts,
            'jobDistricts' => $jobDistricts,
            'companyDistrictOptions' => $companyDistrictOptions,
            'jobDistrictOptions' => $jobDistrictOptions,
            'categories' => $categories,
            'packages' => $packages,
            'educationLevels' => EducationLevel::cases(),
            'jobTypes' => JobType::cases(),
            'workSystems' => WorkSystem::cases(),
            'applyMethods' => ApplyMethod::cases(),
            'selectedPackage' => $selectedPackage,
            'selectedCategory' => $selectedCategory,
            'selectedDistrict' => $selectedDistrict,
        ]);
    }
}
