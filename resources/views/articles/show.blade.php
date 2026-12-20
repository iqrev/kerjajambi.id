<x-layouts.app :seo="$seo">
    @push('jsonld')
        @if (! empty($seo['breadcrumbs_jsonld']))
            <script type="application/ld+json">{!! json_encode($seo['breadcrumbs_jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
        @if (! empty($seo['article_jsonld']))
            <script type="application/ld+json">{!! json_encode($seo['article_jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    @endpush

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Artikel Karier', 'url' => route('articles.index')],
            ['label' => $article->title],
        ]" />

        <div class="grid gap-8 lg:grid-cols-12">
            <article class="lg:col-span-8 rounded-[12px] border border-border bg-white p-6 md:p-8 space-y-5">
                <div class="border-b border-border pb-4">
                    <span class="inline-block rounded-[6px] bg-[#EFF6FF] px-2.5 py-1 text-xs font-medium text-primary">
                        {{ $article->category->label() }}
                    </span>
                    <h1 class="mt-3 text-[26px] font-bold leading-tight text-ink md:text-3xl">
                        {{ $article->title }}
                    </h1>
                    <p class="mt-2 text-xs text-muted">
                        Dipublikasikan {{ ($article->published_at ?? $article->created_at)?->timezone('Asia/Jakarta')->format('d M Y') }}
                    </p>
                </div>

                <div class="space-y-4 text-sm leading-relaxed text-[#334155] md:text-base whitespace-pre-line">
                    {{ $article->content }}
                </div>

                <div class="mt-6 rounded-[10px] border border-border bg-surface p-5">
                    <p class="text-base font-semibold text-ink">Siap melamar kerja di Provinsi Jambi?</p>
                    <p class="mt-1 text-sm text-[#475569]">
                        Lihat lowongan terbaru yang sudah dikurasi langsung di kabupaten dan kota pilihanmu.
                    </p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a
                            href="{{ route('jobs.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover"
                        >
                            Lihat Semua Lowongan
                        </a>
                        @foreach ($cities as $citySlug => $cityName)
                            <a
                                href="{{ route('jobs.city', $citySlug) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-3 text-xs font-medium text-ink hover:border-primary hover:text-primary"
                            >
                                {{ $cityName }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">
                    <x-sponsor-slot placement="article_detail" />
                </div>
            </article>

            <aside class="lg:col-span-4 space-y-4">
                <div class="rounded-[12px] border border-border bg-surface p-5 space-y-3">
                    <h2 class="text-base font-semibold text-ink">Artikel Lainnya</h2>
                    @if ($relatedArticles->isNotEmpty())
                        <ul class="space-y-3">
                            @foreach ($relatedArticles as $item)
                                <li class="border-b border-border pb-3 last:border-none last:pb-0">
                                    <a href="{{ route('articles.show', $item->slug) }}" class="text-sm font-medium text-ink hover:text-primary">
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-muted">Belum ada artikel lain.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
