<?php

namespace App\Livewire\Career;

use App\Enums\CvInputMode;
use App\Models\Job;
use App\Services\Cv\CvOrderService;
use App\Services\Cv\CvTextExtractorService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class CvTailorForm extends Component
{
    use WithFileUploads;

    public string $job_id = '';

    public string $input_mode = 'upload';

    /** @var TemporaryUploadedFile|null */
    public $cv_file = null;

    public string $uploaded_preview_text = '';

    // Manual input fields
    public string $manual_headline = '';

    public string $manual_location = '';

    public string $manual_summary = '';

    public string $manual_skills = '';

    public string $manual_experience = '';

    public string $manual_education = '';

    public string $manual_certifications = '';

    // Contact & consent
    public string $customer_name = '';

    public string $customer_email = '';

    public string $customer_phone = '';

    public bool $privacy_accepted = false;

    // Honeypot
    public string $website_hp = '';

    public function mount(?Job $selectedJob = null): void
    {
        if ($selectedJob !== null) {
            $this->job_id = (string) $selectedJob->id;
        }
    }

    public function updatedCvFile(CvTextExtractorService $extractor): void
    {
        $this->uploaded_preview_text = '';
        $this->resetErrorBag('cv_file');

        if ($this->cv_file) {
            $this->uploaded_preview_text = $extractor->extractFromUploadedFile($this->cv_file);
        }
    }

    public function setInputMode(string $mode): void
    {
        if (in_array($mode, [CvInputMode::Upload->value, CvInputMode::Manual->value], true)) {
            $this->input_mode = $mode;
            $this->resetErrorBag();
        }
    }

    public function submit(CvOrderService $orderService): mixed
    {
        if (trim($this->website_hp) !== '') {
            return $this->redirect(route('career.cv'), navigate: false);
        }

        $rateKey = 'cv-tailor:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $this->addError('customer_email', 'Terlalu banyak permintaan dalam 1 jam terakhir. Silakan coba beberapa saat lagi.');

            return null;
        }

        $rules = [
            'job_id' => ['nullable', Rule::exists('jobs', 'id')],
            'input_mode' => ['required', Rule::in([CvInputMode::Upload->value, CvInputMode::Manual->value])],
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:30'],
            'privacy_accepted' => ['accepted'],
        ];

        if ($this->input_mode === CvInputMode::Upload->value) {
            $rules['cv_file'] = ['required', 'file', 'max:2048'];
        } else {
            $rules['manual_headline'] = ['required', 'string', 'min:3', 'max:150'];
            $rules['manual_location'] = ['nullable', 'string', 'max:150'];
            $rules['manual_summary'] = ['nullable', 'string', 'max:1000'];
            $rules['manual_skills'] = ['required', 'string', 'min:2', 'max:1000'];
            $rules['manual_experience'] = ['nullable', 'string', 'max:4000'];
            $rules['manual_education'] = ['required', 'string', 'min:3', 'max:2000'];
            $rules['manual_certifications'] = ['nullable', 'string', 'max:1500'];
        }

        $validated = $this->validate($rules, [
            'cv_file.required' => 'Unggah berkas CV PDF atau DOCX terlebih dahulu.',
            'cv_file.max' => 'Ukuran berkas CV maksimal 2 MB.',
            'manual_headline.required' => 'Posisi atau keahlian utama wajib diisi.',
            'manual_skills.required' => 'Keahlian wajib diisi minimal satu bidang.',
            'manual_education.required' => 'Riwayat pendidikan wajib diisi.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_email.required' => 'Email pengiriman notifikasi wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'privacy_accepted.accepted' => 'Kamu wajib menyetujui kebijakan retensi privasi data 24 jam (UU PDP).',
        ]);

        RateLimiter::hit($rateKey, 3600);

        $created = $orderService->createOrder(
            $validated,
            $this->input_mode === CvInputMode::Upload->value ? $this->cv_file : null,
        );

        $targetUrl = filled($created['payment_url'])
            ? (string) $created['payment_url']
            : route('career.cv.status', $created['cv']->tracking_code);

        return $this->redirect($targetUrl, navigate: false);
    }

    public function render(CvOrderService $orderService, CvTextExtractorService $extractor): View
    {
        $activeJobs = Job::query()
            ->active()
            ->with(['company', 'district'])
            ->defaultListingOrder()
            ->take(50)
            ->get();

        $jobOptions = $activeJobs
            ->map(fn (Job $job): array => [
                'value' => (string) $job->id,
                'label' => $job->title,
                'sublabel' => trim(($job->company?->name ?? 'Perusahaan').' | '.$job->shortLocation()),
            ])
            ->values()
            ->all();

        $selectedJob = $this->job_id !== ''
            ? $activeJobs->firstWhere('id', (int) $this->job_id)
            : null;

        $preview = $extractor->buildPreviewData(
            [
                'customer_name' => $this->customer_name,
                'customer_email' => $this->customer_email,
                'customer_phone' => $this->customer_phone,
                'manual_headline' => $this->manual_headline,
                'manual_location' => $this->manual_location,
                'manual_summary' => $this->manual_summary,
                'manual_skills' => $this->manual_skills,
                'manual_experience' => $this->manual_experience,
                'manual_education' => $this->manual_education,
                'manual_certifications' => $this->manual_certifications,
            ],
            $this->input_mode === CvInputMode::Upload->value ? $this->uploaded_preview_text : null,
            $selectedJob?->title,
        );

        return view('livewire.career.cv-tailor-form', [
            'price' => $orderService->currentPrice(),
            'jobOptions' => $jobOptions,
            'selectedJob' => $selectedJob,
            'preview' => $preview,
        ]);
    }
}
