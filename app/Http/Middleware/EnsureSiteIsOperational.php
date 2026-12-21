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

        return redirect()->route('pages.maintenance', status: Response::HTTP_FOUND);
    }
}
