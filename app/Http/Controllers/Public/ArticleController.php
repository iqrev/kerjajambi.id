<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\District;
use App\Models\SlugRedirect;
use App\Services\Job\JobSeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private readonly JobSeoService $seoService,
    ) {}

    public function index(): View
    {
        $articles = Article::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('articles.index', [
            'articles' => $articles,
            'seo' => [
                'title' => 'Artikel & Panduan Karier Lokal Jambi | KerjaJambi',
                'description' => 'Kumpulan panduan melamar kerja, pengurusan AK1 dan SKCK, serta tips karier lokal untuk pencari kerja di Provinsi Jambi.',
                'canonical' => route('articles.index'),
            ],
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $article = Article::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $article) {
            $redirectSlug = SlugRedirect::resolve('article', $slug);
            if ($redirectSlug !== null) {
                return redirect()->route('articles.show', $redirectSlug, 301);
            }

            abort(404);
        }

        $article->increment('views_count');

        $relatedArticles = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $cities = array_slice(District::cityOptions(), 0, 6, true);

        $breadcrumbs = $this->seoService->buildBreadcrumbSchema([
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Artikel Karier', 'url' => route('articles.index')],
            ['label' => $article->title, 'url' => route('articles.show', $article->slug)],
        ]);

        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->seo_description ?: ($article->excerpt ?: ''),
            'datePublished' => ($article->published_at ?? $article->created_at ?? now())->toAtomString(),
            'dateModified' => ($article->updated_at ?? now())->toAtomString(),
            'mainEntityOfPage' => route('articles.show', $article->slug),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'KerjaJambi',
            ],
        ];

        return view('articles.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'cities' => $cities,
            'seo' => [
                'title' => $article->seo_title ?: "{$article->title} | KerjaJambi",
                'description' => $article->seo_description ?: ($article->excerpt ?: $article->title),
                'canonical' => route('articles.show', $article->slug),
                'og_type' => 'article',
                'breadcrumbs_jsonld' => $breadcrumbs,
                'article_jsonld' => $articleSchema,
            ],
        ]);
    }
}
