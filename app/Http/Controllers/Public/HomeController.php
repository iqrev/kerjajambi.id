<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Services\Job\JobSeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly JobSeoService $seoService,
    ) {}

    public function index(): View
    {
        $cities = District::cityOptions();

        $cityCounts = Job::query()
            ->active()
            ->join('districts', 'districts.id', '=', 'jobs.district_id')
            ->selectRaw('districts.city_slug, COUNT(jobs.id) as total')
            ->groupBy('districts.city_slug')
            ->pluck('total', 'districts.city_slug');

        $cityCards = [];
        foreach ($cities as $citySlug => $cityName) {
            $cityCards[] = [
                'slug' => $citySlug,
                'name' => $cityName,
                'jobs_count' => (int) ($cityCounts[$citySlug] ?? 0),
            ];
        }

        $categories = JobCategory::query()
            ->active()
            ->withCount([
                'jobs as active_jobs_count' => fn ($query) => $query->active(),
            ])
            ->take(8)
            ->get(['id', 'name', 'slug', 'icon']);

        $featuredJobs = Job::query()
            ->active()
            ->featured()
            ->with(['company', 'category', 'district'])
            ->defaultListingOrder()
            ->take(3)
            ->get();

        $featuredIds = $featuredJobs->pluck('id');

        $latestJobs = Job::query()
            ->active()
            ->when($featuredIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $featuredIds))
            ->with(['company', 'category', 'district'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        if ($latestJobs->isEmpty() && $featuredJobs->isNotEmpty()) {
            $latestJobs = $featuredJobs->take(3);
        }

        $stats = [
            'active_jobs' => Job::query()->active()->count(),
            'companies' => Job::query()->active()->distinct('company_id')->count('company_id'),
            'cities' => count($cities),
        ];

        $faqItems = [
            [
                'question' => 'Apakah melamar di KerjaJambi gratis?',
                'answer' => 'Ya, pencari kerja dapat mencari dan melamar semua lowongan di KerjaJambi tanpa biaya apa pun.',
            ],
            [
                'question' => 'Wilayah mana saja yang tersedia?',
                'answer' => 'Mencakup Kota Jambi dan seluruh 10 kabupaten/kota lainnya di Provinsi Jambi hingga tingkat kecamatan.',
            ],
            [
                'question' => 'Apakah lowongan di sini diverifikasi?',
                'answer' => 'Setiap kiriman lowongan diperiksa tim moderator terlebih dulu sebelum tayang agar aman dari info palsu.',
            ],
            [
                'question' => 'Bagaimana cara pasang lowongan?',
                'answer' => 'Perusahaan atau pemilik usaha cukup mengisi formulir di halaman Pasang Loker tanpa perlu registrasi akun.',
            ],
        ];

        $showcaseJobs = $featuredJobs
            ->concat($latestJobs)
            ->unique('id')
            ->values();

        return view('home', [
            'seo' => $this->seoService->forHome($showcaseJobs, $faqItems),
            'cities' => $cities,
            'cityCards' => $cityCards,
            'categories' => $categories,
            'featuredJobs' => $featuredJobs,
            'latestJobs' => $latestJobs,
            'stats' => $stats,
            'faqItems' => $faqItems,
        ]);
    }
}
