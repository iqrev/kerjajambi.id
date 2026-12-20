<?php

namespace App\Livewire\Jobs;

use App\Enums\ApplyMethod;
use App\Models\Job;
use App\Models\Setting;
use App\Services\Career\ApplicationMessageService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;

class ApplicationMessageModal extends Component
{
    public int $jobId;

    public bool $open = false;

    public string $applicant_name = '';

    public string $applicant_summary = '';

    public string $channel = 'whatsapp';

    public string $generated_subject = '';

    public string $generated_body = '';

    public string $website_hp = '';

    public function mount(int $jobId): void
    {
        $this->jobId = $jobId;
    }

    public function openModal(): void
    {
        $this->resetErrorBag();
        $this->open = true;
    }

    public function closeModal(): void
    {
        $this->open = false;
    }

    public function generateMessage(ApplicationMessageService $service): void
    {
        if (! Setting::isAiEnabled()) {
            $this->addError('applicant_name', 'Fitur pembuat pesan lamaran sedang dinonaktifkan.');

            return;
        }

        if (trim($this->website_hp) !== '') {
            return;
        }

        $rateKey = 'app-msg:'.request()->ip();
        $maxAttempts = (int) config('kerjajambi.rate_limits.message_per_10min', 5);

        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts)) {
            $this->addError('applicant_name', 'Batas maksimal 5 pembuatan pesan per 10 menit telah tercapai. Silakan coba lagi nanti.');

            return;
        }

        $validated = $this->validate([
            'applicant_name' => ['required', 'string', 'min:2', 'max:120'],
            'applicant_summary' => ['nullable', 'string', 'max:300'],
            'channel' => ['required', Rule::in(['whatsapp', 'email'])],
        ], [
            'applicant_name.required' => 'Nama lengkap kamu wajib diisi.',
            'applicant_name.min' => 'Nama minimal 2 karakter.',
        ]);

        RateLimiter::hit($rateKey, 600);

        $job = Job::query()->with(['company', 'district'])->findOrFail($this->jobId);
        $result = $service->generate(
            job: $job,
            applicantName: (string) $validated['applicant_name'],
            channel: (string) $validated['channel'],
            applicantSummary: (string) ($validated['applicant_summary'] ?? ''),
        );

        $this->generated_subject = $result['subject'];
        $this->generated_body = $result['body'];
    }

    public function resetResult(): void
    {
        $this->generated_subject = '';
        $this->generated_body = '';
    }

    public function render(): View
    {
        $job = Job::query()->with('company')->find($this->jobId);

        $whatsappUrl = null;
        if (
            $job !== null
            && $job->apply_method === ApplyMethod::Whatsapp
            && filled($job->apply_contact)
            && $this->generated_body !== ''
            && $this->channel === 'whatsapp'
        ) {
            $digits = preg_replace('/\D+/', '', (string) $job->apply_contact) ?? '';
            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            }
            if ($digits !== '') {
                $whatsappUrl = 'https://wa.me/'.$digits.'?text='.rawurlencode($this->generated_body);
            }
        }

        return view('livewire.jobs.application-message-modal', [
            'job' => $job,
            'whatsappUrl' => $whatsappUrl,
        ]);
    }
}
