<?php

namespace App\Http\Controllers\Public;

use App\Enums\JobEventType;
use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\SlugRedirect;
use App\Services\Analytics\AnalyticsService;
use App\Services\Job\JobSeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobDetailController extends Controller
{
    public function __construct(
        private readonly AnalyticsService $analyticsService,
        private readonly JobSeoService $seoService,
    ) {}

    public function show(string $slug, Request $request): View|RedirectResponse
    {
        $job = Job::query()
            ->with(['company.district', 'category', 'district'])
            ->where('slug', $slug)
            ->first();

        if (! $job) {
            $redirectSlug = SlugRedirect::resolve('job', $slug);
            if ($redirectSlug !== null) {
                return redirect()->route('jobs.show', $redirectSlug, 301);
            }

            abort(404);
        }

        if (! $job->isPubliclyVisible()) {
            abort(404);
        }

        $isExpired = $job->isCurrentlyExpired();

        if (! $isExpired) {
            $job->increment('views_count');
            $this->analyticsService->logJobEvent(
                job: $job,
                eventType: JobEventType::View,
                ipAddress: $request->ip(),
                userAgent: $request->userAgent(),
            );
        }

        $relatedJobs = Job::query()
            ->active()
            ->where('id', '!=', $job->id)
            ->with(['company', 'category', 'district'])
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$job->category_id])
            ->orderByRaw('CASE WHEN district_id = ? THEN 0 ELSE 1 END', [$job->district_id])
            ->defaultListingOrder()
            ->take(3)
            ->get();

        return view('jobs.show', [
            'seo' => $this->seoService->forJobDetail($job),
            'job' => $job,
            'isExpired' => $isExpired,
            'relatedJobs' => $relatedJobs,
        ]);
    }
}
