<?php

namespace App\Http\Controllers\Career;

use App\Enums\CvProcessingStatus;
use App\Http\Controllers\Controller;
use App\Models\CvGeneration;
use App\Models\Job;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CvTailorController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Setting::isCvEnabled(), 404);

        $jobSlug = trim((string) $request->query('job', ''));
        $selectedJob = $jobSlug !== ''
            ? Job::query()->active()->with(['company', 'district'])->where('slug', $jobSlug)->first()
            : null;

        return view('career.cv-index', [
            'selectedJob' => $selectedJob,
            'seo' => [
                'title' => 'Sesuaikan CV ATS Satu Kolom | KerjaJambi',
                'description' => 'Rapikan CV ke format PDF satu kolom ATS-friendly dan sesuaikan dengan lowongan kerja di Provinsi Jambi. Retensi berkas dibatasi 24 jam sesuai UU PDP.',
                'canonical' => route('career.cv'),
            ],
        ]);
    }

    public function status(string $code): View
    {
        abort_unless(Setting::isCvEnabled(), 404);

        $cv = CvGeneration::query()
            ->with(['job.company'])
            ->where('tracking_code', $code)
            ->firstOrFail();

        return view('career.cv-status', [
            'cv' => $cv,
            'seo' => [
                'title' => "Status CV {$cv->tracking_code} | KerjaJambi",
                'description' => 'Pantau status pembayaran, pemrosesan AI CV ATS, dan unduh hasil CV dalam masa berlaku 24 jam.',
                'canonical' => route('career.cv.status', $cv->tracking_code),
                'robots' => 'noindex, nofollow',
            ],
        ]);
    }

    public function download(string $code): StreamedResponse
    {
        abort_unless(Setting::isCvEnabled(), 404);

        $cv = CvGeneration::query()
            ->where('tracking_code', $code)
            ->firstOrFail();

        if (
            $cv->processing_status === CvProcessingStatus::Expired
            || $cv->download_expires_at === null
            || $cv->download_expires_at->isPast()
        ) {
            abort(410, 'Masa unduh CV telah berakhir dan file telah dihapus demi privasi data.');
        }

        if ($cv->processing_status !== CvProcessingStatus::Completed || blank($cv->output_file_path)) {
            abort(404);
        }

        $disk = Storage::disk('private_cv');
        $path = (string) $cv->output_file_path;

        if (! $disk->exists($path)) {
            abort(404);
        }

        return $disk->download($path, 'CV-ATS-'.$cv->tracking_code.'.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
