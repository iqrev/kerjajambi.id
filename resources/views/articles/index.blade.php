<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Artikel Karier'],
        ]" />

        <div class="max-w-3xl">
            <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">
                Artikel & Panduan Karier Jambi
            </h1>
            <p class="mt-2 text-base leading-relaxed text-[#475569]">
                Informasi praktis seputar persiapan berkas lamaran, dokumen kerja daerah, dan tips menghadapi seleksi di perusahaan Provinsi Jambi.
            </p>
        </div>

        @if ($articles->isNotEmpty())
            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="flex flex-col justify-between rounded-[12px] border border-border bg-white p-5 transition-colors duration-150 hover:border-primary">
                        <div>
                            <span class="inline-block rounded-[6px] bg-[#EFF6FF] px-2.5 py-1 text-xs font-medium text-primary">
                                {{ $article->category->label() }}
                            </span>
                            <h2 class="mt-3 text-lg font-semibold leading-snug text-ink">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-primary">
                                    {{ $article->title }}
                                </a>
                            </h2>
                            @if ($article->excerpt)
                                <p class="mt-2 text-sm leading-relaxed text-[#475569]">
                                    {{ $article->excerpt }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-border pt-3 text-xs text-muted">
                            <span>{{ ($article->published_at ?? $article->created_at)?->timezone('Asia/Jakarta')->format('d M Y') }}</span>
                            <a href="{{ route('articles.show', $article->slug) }}" class="font-semibold text-primary hover:underline">
                                Baca Panduan
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $articles->links('components.pagination') }}
            </div>
        @else
            <div class="mt-6">
                <x-empty-state
                    title="Belum ada artikel yang tayang"
                    description="Artikel panduan karier Jambi sedang disiapkan. Sementara itu kamu bisa langsung menelusuri lowongan aktif."
                    action-label="Cari Loker Jambi"
                    :action-url="route('jobs.index')"
                />
            </div>
        @endif

        <div class="mt-10">
            <x-sponsor-slot placement="article_detail" />
        </div>
    </div>
</x-layouts.app>
