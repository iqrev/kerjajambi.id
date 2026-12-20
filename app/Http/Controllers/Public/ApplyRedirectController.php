<?php

namespace App\Http\Controllers\Public;

use App\Enums\ApplyMethod;
use App\Enums\JobEventType;
use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Services\Analytics\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ApplyRedirectController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
    ) {}

    public function redirect(string $slug, Request $request): RedirectResponse
    {
        $job = Job::query()
            ->with('company')
            ->where('slug', $slug)
            ->firstOrFail();

        if (! $job->isPubliclyVisible()) {
            abort(404);
        }

        if ($job->status !== JobStatus::Published || $job->isCurrentlyExpired()) {
            abort(410, 'Lowongan ini sudah kedaluwarsa dan tidak menerima lamaran.');
        }

        [$targetUrl, $eventType] = $this->resolveTargetAndEvent($job);

        $job->increment('apply_clicks');
        $this->analyticsService->logJobEvent(
            job: $job,
            eventType: $eventType,
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        return redirect()->away($targetUrl);
    }

    /**
     * @return array{0: string, 1: JobEventType}
     */
    private function resolveTargetAndEvent(Job $job): array
    {
        return match ($job->apply_method) {
            ApplyMethod::Whatsapp => [
                $this->buildWhatsappUrl($job),
                JobEventType::ApplyWhatsapp,
            ],
            ApplyMethod::Email => [
                $this->buildMailtoUrl($job),
                JobEventType::ApplyEmail,
            ],
            ApplyMethod::ExternalUrl => [
                $this->validateExternalUrl($job->apply_url),
                JobEventType::ApplyExternal,
            ],
        };
    }

    private function buildWhatsappUrl(Job $job): string
    {
        $digits = preg_replace('/\D+/', '', (string) $job->apply_contact);

        if ($digits === '' || strlen($digits) < 8) {
            abort(422, 'Nomor WhatsApp lamaran tidak valid.');
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        $companyName = $job->company?->name ?? 'Bapak/Ibu HRD';
        $message = rawurlencode("Halo {$companyName}, saya melihat lowongan {$job->title} di KerjaJambi dan berminat melamar.");

        return "https://wa.me/{$digits}?text={$message}";
    }

    private function buildMailtoUrl(Job $job): string
    {
        $email = trim((string) $job->apply_contact);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            abort(422, 'Alamat email lamaran tidak valid.');
        }

        $subject = rawurlencode("Lamaran {$job->title} - KerjaJambi");

        return "mailto:{$email}?subject={$subject}";
    }

    private function validateExternalUrl(?string $url): string
    {
        $cleanUrl = trim((string) $url);

        if ($cleanUrl === '' || ! filter_var($cleanUrl, FILTER_VALIDATE_URL)) {
            abort(422, 'Tautan lamaran eksternal tidak valid.');
        }

        $scheme = strtolower((string) parse_url($cleanUrl, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true)) {
            abort(422, 'Skema tautan lamaran tidak aman.');
        }

        return $cleanUrl;
    }
}
