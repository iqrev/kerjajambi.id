<?php

use App\Http\Controllers\Career\CvTailorController;
use App\Http\Controllers\Employer\InvoicePdfController;
use App\Http\Controllers\Employer\OrderTrackingController;
use App\Http\Controllers\Public\ApplyRedirectController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\JobDetailController;
use App\Http\Controllers\Public\JobListingController;
use App\Http\Controllers\Public\MaintenancePageController;
use App\Http\Controllers\Public\SponsorRedirectController;
use App\Http\Controllers\Public\StaticPageController;
use App\Http\Controllers\Seo\RobotsController;
use App\Http\Controllers\Seo\SitemapController;
use App\Http\Controllers\Webhook\PaymentWebhookController;
use App\Http\Middleware\EnsureSiteIsOperational;
use App\Models\District;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Route;

Route::get('/maintenance', MaintenancePageController::class)->name('pages.maintenance');

Route::middleware(EnsureSiteIsOperational::class)->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::permanentRedirect('/jobs', '/loker');
    Route::get('/jobs/{slug}', fn (string $slug) => redirect()->route('jobs.show', $slug, 301));

    Route::get('/loker', [JobListingController::class, 'index'])->name('jobs.index');
    Route::get('/loker/kategori/{slug}', [JobListingController::class, 'category'])->name('jobs.category');
    Route::get('/loker/wilayah/{citySlug}', [JobListingController::class, 'city'])->name('jobs.city');
    Route::get('/loker/{slug}/lamar', [ApplyRedirectController::class, 'redirect'])->name('jobs.apply');
    Route::get('/sponsor/{sponsor}/klik', [SponsorRedirectController::class, 'redirect'])->name('sponsors.click');
    Route::get('/loker/{slug}', [JobDetailController::class, 'show'])->name('jobs.show');

    Route::get('/tentang-kami', [StaticPageController::class, 'about'])->name('pages.about');
    Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
    Route::get('/panduan-melamar', [StaticPageController::class, 'guide'])->name('pages.guide');
    Route::get('/tips-karier', [StaticPageController::class, 'tips'])->name('pages.tips');
    Route::get('/kebijakan-privasi', [StaticPageController::class, 'privacy'])->name('pages.privacy');
    Route::get('/syarat-ketentuan', [StaticPageController::class, 'terms'])->name('pages.terms');
    Route::get('/faq', [StaticPageController::class, 'faq'])->name('pages.faq');
    Route::get('/kontak', [StaticPageController::class, 'contact'])->name('pages.contact');
    Route::get('/post-job', function () {
        $categories = JobCategory::query()
            ->active()
            ->orderBy('name')
            ->pluck('name')
            ->values();

        $districtsByCity = District::query()
            ->active()
            ->orderBy('city')
            ->orderBy('name')
            ->get(['city', 'name'])
            ->groupBy('city')
            ->map(fn ($items) => $items->pluck('name')->values())
            ->toArray();

        return view('pages.post-job', [
            'seo' => [
                'title' => 'Pasang Lowongan Kerja di Jambi | KerjaJambi.id',
                'description' => 'Publikasikan lowongan kerja perusahaan Anda di Provinsi Jambi melalui platform KerjaJambi.',
                'canonical' => url('/post-job'),
            ],
            'categories' => $categories,
            'districtsByCity' => $districtsByCity,
        ]);
    })->name('pages.post-job');

    Route::get('/pasang-loker', [OrderTrackingController::class, 'create'])->name('employer.create');
    Route::get('/pasang-loker/sukses', [OrderTrackingController::class, 'success'])->name('employer.success');
    Route::get('/tracking/{code}', [OrderTrackingController::class, 'show'])->name('employer.tracking');
    Route::get('/tracking/{code}/invoice', [InvoicePdfController::class, 'download'])->name('employer.invoice');
});

Route::post('/webhooks/payment/{provider}', [PaymentWebhookController::class, 'handle'])->name('webhooks.payment');

Route::middleware(EnsureSiteIsOperational::class)->group(function (): void {
    Route::get('/cek-cv', [CvTailorController::class, 'index'])->name('career.cv');
    Route::get('/cek-cv/status/{code}', [CvTailorController::class, 'status'])->name('career.cv.status');
    Route::get('/cek-cv/download/{code}', [CvTailorController::class, 'download'])
        ->middleware('signed')
        ->name('career.cv.download');

    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('seo.sitemap');
    Route::get('/robots.txt', [RobotsController::class, 'index'])->name('seo.robots');
});
