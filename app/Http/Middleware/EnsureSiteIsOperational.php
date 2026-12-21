<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiteIsOperational
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Setting::isMaintenanceEnabled()) {
            return $next($request);
        }

        return response()
            ->view('pages.maintenance', [
                'seo' => [
                    'title' => 'KerjaJambi Sedang Dalam Pemeliharaan',
                    'description' => 'KerjaJambi sedang menjalani pemeliharaan. Silakan kembali beberapa saat lagi.',
                    'canonical' => url()->current(),
                    'robots' => 'noindex, nofollow',
                ],
            ], Response::HTTP_SERVICE_UNAVAILABLE)
            ->header('Retry-After', '3600');
    }
}
