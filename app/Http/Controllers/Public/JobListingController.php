<?php

namespace App\Http\Controllers\Public;

use App\Enums\EducationLevel;
use App\Enums\JobType;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\JobCategory;
use App\Services\Analytics\AnalyticsService;
use App\Services\Job\JobSearchService;
use App\Services\Job\JobSeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function __construct(
        private readonly JobSearchService $searchService,
        private readonly AnalyticsService $analyticsService,
        private readonly JobSeoService $seoService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only([
            'q',
            'city',
            'district',
            'category',
            'education',
            'job_type',
            'salary_disclosed',
            'sort',
        ]);

        $jobs = $this->searchService->search($filters, 14);

        $this->analyticsService->logSearch(
            query: $filters['q'] ?? null,
            filters: array_diff_key($filters, ['q' => true]),
            resultsCount: $jobs->total(),
        );

        return view('jobs.index', [
            'seo' => $this->seoService->forListing($filters),
            'jobs' => $jobs,
            'filters' => $filters,
            'cities' => District::cityOptions(),
            'districts' => $this->orderedDistricts(),
            'categories' => JobCategory::query()
                ->active()
                ->withCount(['jobs' => fn ($query) => $query->active()])
                ->orderByDesc('jobs_count')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
            'educationLevels' => EducationLevel::cases(),
            'jobTypes' => JobType::cases(),
        ]);
    }

    public function category(string $slug, Request $request): View
    {
        $category = JobCategory::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $filters = array_merge(
            $request->only(['q', 'city', 'district', 'education', 'job_type', 'salary_disclosed', 'sort']),
            ['category' => $category->slug]
        );

        $jobs = $this->searchService->search($filters, 14);

        $this->analyticsService->logSearch(
            query: $filters['q'] ?? null,
            filters: array_diff_key($filters, ['q' => true]),
            resultsCount: $jobs->total(),
        );

        return view('jobs.category', [
            'seo' => $this->seoService->forCategory($category),
            'category' => $category,
            'jobs' => $jobs,
            'filters' => $filters,
            'cities' => District::cityOptions(),
            'districts' => $this->orderedDistricts(),
            'educationLevels' => EducationLevel::cases(),
            'jobTypes' => JobType::cases(),
        ]);
    }

    public function city(string $citySlug, Request $request): View
    {
        $cities = District::cityOptions();
        abort_unless(array_key_exists($citySlug, $cities), 404);

        $cityName = $cities[$citySlug];
        $cityDistricts = District::query()
            ->active()
            ->where('city_slug', $citySlug)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'city', 'city_slug']);

        $filters = array_merge(
            $request->only(['q', 'district', 'category', 'education', 'job_type', 'salary_disclosed', 'sort']),
            ['city' => $citySlug]
        );

        $jobs = $this->searchService->search($filters, 14);

        $this->analyticsService->logSearch(
            query: $filters['q'] ?? null,
            filters: array_diff_key($filters, ['q' => true]),
            resultsCount: $jobs->total(),
        );

        return view('jobs.city', [
            'seo' => $this->seoService->forCity($citySlug, $cityName, $jobs->total()),
            'citySlug' => $citySlug,
            'cityName' => $cityName,
            'cityDistricts' => $cityDistricts,
            'jobs' => $jobs,
            'filters' => $filters,
            'cities' => $cities,
            'districts' => $cityDistricts,
            'categories' => JobCategory::query()
                ->active()
                ->withCount(['jobs' => fn ($query) => $query->active()])
                ->orderByDesc('jobs_count')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']),
            'educationLevels' => EducationLevel::cases(),
            'jobTypes' => JobType::cases(),
        ]);
    }

    /**
     * @return Collection<int, District>
     */
    private function orderedDistricts(): Collection
    {
        return District::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'city', 'city_slug'])
            ->sortBy(fn (District $d): string => District::citySortKey($d->city).'|'.$d->name)
            ->values();
    }
}
