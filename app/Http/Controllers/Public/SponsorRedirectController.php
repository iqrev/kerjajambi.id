<?php

namespace App\Http\Controllers\Public;

use App\Enums\SponsorStatus;
use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use App\Services\Analytics\SponsorAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SponsorRedirectController extends Controller
{
    public function redirect(Sponsor $sponsor, Request $request, SponsorAnalyticsService $analytics): RedirectResponse
    {
        if ($sponsor->status !== SponsorStatus::Active) {
            abort(404);
        }

        $url = trim((string) $sponsor->destination_url);
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($url === '' || ! in_array($scheme, ['http', 'https'], true) || ! filter_var($url, FILTER_VALIDATE_URL)) {
            abort(404);
        }

        $analytics->recordClick($sponsor, $request->ip());

        return redirect()->away($url);
    }
}
