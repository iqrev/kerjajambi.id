<?php

namespace App\Livewire\Jobs;

use App\Enums\JobReportCategory;
use App\Enums\JobReportStatus;
use App\Models\Job;
use App\Models\JobReport;
use App\Services\Analytics\AnalyticsService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class JobReportModal extends Component
{
    public int $jobId;

    public string $jobTitle = '';

    public bool $open = false;

    public bool $submitted = false;

    public string $category = '';

    public string $description = '';

    public string $reporter_contact = '';

    public string $website = '';

    public function mount(int $jobId, string $jobTitle = ''): void
    {
        $this->jobId = $jobId;
        $this->jobTitle = $jobTitle;
    }

    public function openModal(): void
    {
        $this->resetErrorBag();
        $this->submitted = false;
        $this->open = true;
    }

    public function closeModal(): void
    {
        $this->open = false;
    }

    public function submit(AnalyticsService $analyticsService): void
    {
        if (trim($this->website) !== '') {
            $this->reset(['category', 'description', 'reporter_contact', 'website']);
            $this->submitted = true;

            return;
        }

        $ip = request()->ip() ?: 'unknown';
        $ipHash = $analyticsService->hashValue($ip);
        $rateKey = 'job-report:'.$ipHash;
        $maxPerHour = (int) config('kerjajambi.rate_limits.report_per_hour', 5);

        if (RateLimiter::tooManyAttempts($rateKey, $maxPerHour)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $minutes = max(1, (int) ceil($seconds / 60));
            $this->addError('rate_limit', "Terlalu banyak laporan dari perangkat kamu. Coba lagi dalam {$minutes} menit.");

            return;
        }

        $validated = $this->validate([
            'category' => ['required', Rule::enum(JobReportCategory::class)],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'reporter_contact' => ['nullable', 'string', 'max:150'],
        ], [
            'category.required' => 'Pilih kategori laporan terlebih dahulu.',
            'description.required' => 'Tuliskan keterangan laporan.',
            'description.min' => 'Keterangan minimal 10 karakter.',
            'description.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        Job::query()->findOrFail($this->jobId);

        JobReport::query()->create([
            'job_id' => $this->jobId,
            'category' => $validated['category'],
            'description' => trim($validated['description']),
            'reporter_contact' => filled($validated['reporter_contact']) ? trim((string) $validated['reporter_contact']) : null,
            'reporter_ip_hash' => $ipHash,
            'status' => JobReportStatus::Open,
        ]);

        RateLimiter::hit($rateKey, 3600);

        $this->reset(['category', 'description', 'reporter_contact', 'website']);
        $this->submitted = true;
    }

    public function render(): View
    {
        return view('livewire.jobs.job-report-modal', [
            'categories' => JobReportCategory::cases(),
        ]);
    }
}
