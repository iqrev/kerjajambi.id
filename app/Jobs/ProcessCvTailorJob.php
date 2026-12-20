<?php

namespace App\Jobs;

use App\Enums\CvProcessingStatus;
use App\Enums\PaymentStatus;
use App\Models\CvGeneration;
use App\Models\Setting;
use App\Services\Cv\CvTailorService;
use App\Services\Pdf\CvPdfService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessCvTailorJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [15, 60];

    public function __construct(
        public readonly int $cvGenerationId,
    ) {}

    public function handle(CvTailorService $tailorService, CvPdfService $pdfService): void
    {
        $cv = CvGeneration::query()
            ->with(['job.company', 'job.district'])
            ->find($this->cvGenerationId);

        if (! $cv) {
            return;
        }

        // Strict pay-before-AI guard: never process unpaid or already completed orders.
        if ($cv->payment_status !== PaymentStatus::Paid || $cv->processing_status === CvProcessingStatus::Completed) {
            return;
        }

        $cv->processing_status = CvProcessingStatus::Processing;
        $cv->save();

        try {
            $result = $tailorService->tailor($cv);
            $outputPath = $pdfService->generateToPrivateDisk($cv, $result['cv_data']);

            $expiryHours = max(1, (int) Setting::getValue('cv_download_expiry', config('kerjajambi.cv.download_expiry_hours', 24)));
            $expiresAt = now()->addHours($expiryHours);

            $cv->output_file_path = $outputPath;
            $cv->ai_provider = $result['provider'];
            $cv->processing_status = CvProcessingStatus::Completed;
            $cv->processed_at = now();
            $cv->download_expires_at = $expiresAt;
            $cv->data_expires_at = $expiresAt;
            $cv->error_message = null;
            $cv->save();
        } catch (Throwable $exception) {
            $cv->processing_status = CvProcessingStatus::Failed;
            $cv->error_message = 'Proses penyesuaian CV mengalami kendala sementara. Silakan hubungi tim KerjaJambi dengan kode tracking kamu.';
            $cv->save();

            // Log non-PII tracking reference only.
            Log::warning('CV tailoring job failed', [
                'tracking_code' => $cv->tracking_code,
                'error_class' => class_basename($exception),
            ]);

            throw $exception;
        }
    }
}
