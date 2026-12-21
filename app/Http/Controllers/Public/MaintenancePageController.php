<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class MaintenancePageController extends Controller
{
    public function __invoke(): Response
    {
        if (! Setting::isMaintenanceEnabled()) {
            return redirect()->route('home');
        }

        return response()
            ->view('pages.maintenance', [
                'seo' => [
                    'title' => 'KerjaJambi Sedang Dalam Pemeliharaan',
                    'description' => 'KerjaJambi sedang menjalani pemeliharaan. Silakan kembali beberapa saat lagi.',
                    'canonical' => route('pages.maintenance'),
                    'robots' => 'noindex, nofollow',
                ],
            ], Response::HTTP_SERVICE_UNAVAILABLE)
            ->header('Retry-After', '3600');
    }
}
