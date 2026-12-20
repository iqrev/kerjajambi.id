<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap_xml', now()->addMinutes(15), function (): string {
            $urls = [
                [
                    'loc' => route('home'),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '1.0',
                ],
                [
                    'loc' => route('jobs.index'),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'hourly',
                    'priority' => '0.9',
                ],
            ];

            foreach ([
                'pages.about',
                'pages.guide',
                'pages.tips',
                'pages.privacy',
                'pages.terms',
                'pages.faq',
                'pages.contact',
            ] as $staticRoute) {
                $urls[] = [
                    'loc' => route($staticRoute),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ];
            }

            JobCategory::query()
                ->active()
                ->get(['slug', 'updated_at'])
                ->each(function (JobCategory $category) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('jobs.category', $category->slug),
                        'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'daily',
                        'priority' => '0.8',
                    ];
                });

            foreach (array_keys(District::cityOptions()) as $citySlug) {
                $urls[] = [
                    'loc' => route('jobs.city', $citySlug),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ];
            }

            Article::query()
                ->published()
                ->orderByDesc('published_at')
                ->get(['slug', 'updated_at', 'published_at'])
                ->each(function (Article $article) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('articles.show', $article->slug),
                        'lastmod' => ($article->updated_at ?? $article->published_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                });

            Job::query()
                ->active()
                ->orderByDesc('published_at')
                ->get(['slug', 'updated_at', 'published_at'])
                ->each(function (Job $job) use (&$urls): void {
                    $urls[] = [
                        'loc' => route('jobs.show', $job->slug),
                        'lastmod' => ($job->updated_at ?? $job->published_at ?? now())->toAtomString(),
                        'changefreq' => 'daily',
                        'priority' => '0.8',
                    ];
                });

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $item) {
                $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lines[] = '  <url>';
                $lines[] = "    <loc>{$loc}</loc>";
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
                $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
                $lines[] = "    <priority>{$item['priority']}</priority>";
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
