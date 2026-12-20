<?php

namespace App\Livewire\Career;

use App\Enums\CvProcessingStatus;
use App\Models\CvGeneration;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Livewire\Component;

class CvStatusTracker extends Component
{
    public string $trackingCode;

    public function mount(string $trackingCode): void
    {
        $this->trackingCode = $trackingCode;
    }

    public function render(): View
    {
        $cv = CvGeneration::query()
            ->with(['job.company'])
            ->where('tracking_code', $this->trackingCode)
            ->firstOrFail();

        $shouldPoll = in_array($cv->processing_status, [
            CvProcessingStatus::Queued,
            CvProcessingStatus::Processing,
        ], true);

        $downloadUrl = null;
        if (
            $cv->processing_status === CvProcessingStatus::Completed
            && filled($cv->output_file_path)
            && $cv->download_expires_at !== null
            && $cv->download_expires_at->isFuture()
            && Storage::disk('private_cv')->exists((string) $cv->output_file_path)
        ) {
            $downloadUrl = URL::temporarySignedRoute(
                'career.cv.download',
                $cv->download_expires_at,
                ['code' => $cv->tracking_code]
            );
        }

        return view('livewire.career.cv-status-tracker', [
            'cv' => $cv,
            'shouldPoll' => $shouldPoll,
            'downloadUrl' => $downloadUrl,
        ]);
    }
}
