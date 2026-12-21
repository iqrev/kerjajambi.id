<x-layouts.app :seo="$seo">
    @push('jsonld')
        @foreach ($seo['schemas'] ?? [] as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endpush

    <div class="relative">
        <x-sticky-sponsor-rails />

    <section class="border-b border-border bg-surface py-10 md:py-14">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">
                        Temukan Pekerjaan di Jambi
                    </h1>
                    <p class="mt-3 max-w-2xl text-base leading-relaxed text-[#475569]">
                        Lowongan kerja terkurasi se-Provinsi Jambi. Lamar langsung ke perusahaan, gratis.
                    </p>

                    <search class="mt-6">
                        <form
                            action="{{ route('jobs.index') }}"
                            method="GET"
                            class="rounded-[12px] border border-border bg-white p-3 sm:p-4"
                        >
                            <div class="grid gap-3 sm:grid-cols-12 sm:items-end">
                                <div class="sm:col-span-5">
                                    <label for="home-search-q" class="block text-sm font-medium text-ink">
                                        Posisi atau perusahaan
                                    </label>
                                    <input
                                        id="home-search-q"
                                        type="search"
                                        name="q"
                                        value="{{ request('q') }}"
                                        placeholder="Admin, Kasir, Barista, Kurir"
                                        autocorrect="off"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                    >
                                </div>

                                <div class="sm:col-span-4">
                                    <label for="home-search-city" class="block text-sm font-medium text-ink">
                                        Wilayah Jambi
                                    </label>
                                    <select
                                        id="home-search-city"
                                        name="city"
                                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink"
                                    >
                                        <option value="">Semua Provinsi Jambi</option>
                                        @foreach ($cities as $citySlug => $cityName)
                                            <option value="{{ $citySlug }}">{{ $cityName }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <button
                                        type="submit"
                                        class="inline-flex h-11 w-full items-center justify-center whitespace-nowrap rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                                    >
                                        Cari Lowongan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </search>

                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-[#475569]">
                        <span class="font-medium text-ink">Populer:</span>
                        @foreach (['Admin', 'Kasir', 'Barista', 'Kurir', 'Sales'] as $popularKeyword)
                            <a
                                href="{{ route('jobs.index', ['q' => $popularKeyword]) }}"
                                class="inline-flex min-h-[34px] items-center rounded-[8px] border border-border bg-white px-3 text-xs font-medium text-[#334155] transition-colors duration-150 hover:border-primary hover:text-primary"
                            >
                                {{ $popularKeyword }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-[12px] border border-border bg-white p-5">
                        <div class="grid grid-cols-2 gap-4 border-b border-border pb-4">
                            <div>
                                <p class="text-2xl font-bold text-ink tabular-nums">
                                    {{ number_format($stats['active_jobs'], 0, ',', '.') }}
                                </p>
                                <p class="mt-0.5 text-xs font-medium text-muted">Lowongan Aktif</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-ink tabular-nums">
                                    {{ $stats['cities'] }}
                                </p>
                                <p class="mt-0.5 text-xs font-medium text-muted">Kabupaten & Kota</p>
                            </div>
                        </div>

                        <ul class="mt-4 space-y-3 text-sm text-[#334155]">
                            <li class="flex items-center gap-3">
                                <x-lucide-shield-check class="h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                <span>Dikurasi manual sebelum tayang</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <x-lucide-map-pinned class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                                <span>Lokasi detail hingga desa & Google Maps</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <x-lucide-send class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                                <span>Lamar langsung ke HRD tanpa login</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 pt-8 pb-4 sm:px-6" aria-labelledby="home-about-heading">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Tentang KerjaJambi</p>
                <h2 id="home-about-heading" class="mt-2 text-[22px] font-semibold leading-snug text-ink md:text-[26px]">
                    Portal Loker Lokal Se-Provinsi Jambi
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#475569]">
                    KerjaJambi mempertemukan pencari kerja dengan perusahaan dan pemilik usaha di seluruh 11 Kabupaten/Kota Provinsi Jambi. Setiap lowongan dikurasi manual agar lokasinya jelas, transparan, dan bebas pungutan biaya.
                </p>
                <a
                    href="{{ route('pages.about') }}"
                    class="mt-3 inline-flex min-h-[44px] items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                >
                    <span>Pelajari tentang kami</span>
                    <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                </a>
            </div>

            <div class="space-y-3 lg:col-span-7">
                <div class="flex flex-col justify-between gap-4 rounded-[12px] border border-border bg-white p-5 sm:flex-row sm:items-center">
                    <div class="flex items-start gap-3.5">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] bg-[#EFF6FF] text-primary">
                            <x-lucide-search class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <div>
                            <h3 class="text-base font-semibold text-ink">Sedang Cari Kerja?</h3>
                            <p class="mt-1 text-sm text-[#475569]">Saring loker per wilayah, gaji, dan pendidikan.</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('jobs.index') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-[8px] border border-border bg-white px-4 text-sm font-semibold text-ink transition-colors duration-150 hover:bg-surface"
                    >
                        <span>Cari Loker</span>
                        <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>

                <div class="flex flex-col justify-between gap-4 rounded-[12px] border border-border bg-surface p-5 sm:flex-row sm:items-center">
                    <div class="flex items-start gap-3.5">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[10px] border border-border bg-white text-ink">
                            <x-lucide-briefcase class="h-5 w-5" aria-hidden="true" />
                        </span>
                        <div>
                            <h3 class="text-base font-semibold text-ink">Sedang Merekrut?</h3>
                            <p class="mt-1 text-sm text-[#475569]">Pasang loker perusahaan atau usaha dalam 5 menit.</p>
                        </div>
                    </div>
                    <a
                        href="{{ route('employer.create') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                    >
                        Pasang Loker
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 space-y-8">
        @if ($featuredJobs->isNotEmpty())
            <section aria-labelledby="home-featured-heading">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="home-featured-heading" class="text-[22px] font-semibold text-ink md:text-[26px]">Lowongan Pilihan</h2>
                    <a href="{{ route('jobs.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-medium text-primary hover:underline">
                        <span>Lihat Semua</span>
                        <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredJobs as $job)
                        <x-job-card :job="$job" />
                    @endforeach
                </div>
            </section>
        @endif

        <section aria-labelledby="home-latest-heading">
            <div class="flex items-center justify-between gap-4">
                <h2 id="home-latest-heading" class="text-[22px] font-semibold text-ink md:text-[26px]">Lowongan Terbaru</h2>
                <a href="{{ route('jobs.index', ['sort' => 'newest']) }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-medium text-primary hover:underline">
                    <span>Semua Loker</span>
                    <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                </a>
            </div>

            @if ($latestJobs->isNotEmpty())
                <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestJobs as $job)
                        <x-job-card :job="$job" />
                    @endforeach
                </div>

                <div class="mt-6 flex flex-col items-center justify-center gap-2 sm:flex-row">
                    <a
                        href="{{ route('jobs.index') }}"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover sm:w-auto"
                    >
                        <span>Lihat Semua Lowongan Kerja</span>
                        <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                    </a>
                    <span class="text-xs font-medium text-muted tabular-nums">
                        ({{ number_format($stats['active_jobs'], 0, ',', '.') }} loker aktif)
                    </span>
                </div>
            @else
                <div class="mt-4">
                    <x-empty-state
                        title="Belum ada lowongan aktif"
                        description="Lowongan terbaru akan segera tayang setelah melewati proses kurasi tim kami."
                        action-label="Buka Direktori Loker"
                        :action-url="route('jobs.index')"
                    />
                </div>
            @endif
        </section>
    </div>

    <section class="border-y border-border bg-surface py-8" aria-label="Jelajahi wilayah dan kategori Jambi">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <h2 class="text-lg font-semibold text-ink">Wilayah Provinsi Jambi</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($cityCards as $city)
                            <a
                                href="{{ route('jobs.city', $city['slug']) }}"
                                class="inline-flex min-h-[40px] items-center gap-2 rounded-[8px] border border-border bg-white px-3 text-sm text-ink transition-colors duration-150 hover:border-primary hover:text-primary"
                            >
                                <span>{{ $city['name'] }}</span>
                                <span class="text-xs font-medium text-muted tabular-nums">{{ $city['jobs_count'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <h2 class="text-lg font-semibold text-ink">Kategori Pekerjaan</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('jobs.category', $category->slug) }}"
                                class="inline-flex min-h-[40px] items-center gap-2 rounded-[8px] border border-border bg-white px-3 text-sm text-ink transition-colors duration-150 hover:border-primary hover:text-primary"
                            >
                                <span>{{ $category->name }}</span>
                                <span class="text-xs font-medium text-muted tabular-nums">{{ $category->active_jobs_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6" aria-labelledby="home-faq-heading">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 id="home-faq-heading" class="text-[22px] font-semibold text-ink">Pertanyaan Umum</h2>
                <div class="mt-4 space-y-2.5">
                    @foreach ($faqItems as $faq)
                        <details class="group rounded-[10px] border border-border bg-white">
                            <summary class="flex min-h-[44px] cursor-pointer list-none items-center justify-between gap-4 px-4 py-3.5 text-sm font-semibold text-ink marker:hidden [&::-webkit-details-marker]:hidden">
                                <span>{{ $faq['question'] }}</span>
                                <x-lucide-chevron-down class="h-4 w-4 shrink-0 text-muted transition-transform duration-150 group-open:rotate-180" aria-hidden="true" />
                            </summary>
                            <div class="border-t border-border px-4 py-3 text-sm leading-relaxed text-[#475569]">
                                {{ $faq['answer'] }}
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <h2 class="text-[22px] font-semibold text-ink">Panduan Singkat</h2>
                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('pages.guide') }}" class="flex min-h-[48px] items-center justify-between gap-3 rounded-[10px] border border-border bg-white px-4 py-3 text-sm font-medium text-ink transition-colors duration-150 hover:border-primary hover:text-primary">
                        <span class="flex items-center gap-3">
                            <x-lucide-file-text class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                            <span>Panduan Melamar Kerja</span>
                        </span>
                        <x-lucide-chevron-right class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                    </a>

                    <a href="{{ route('pages.tips') }}" class="flex min-h-[48px] items-center justify-between gap-3 rounded-[10px] border border-border bg-white px-4 py-3 text-sm font-medium text-ink transition-colors duration-150 hover:border-primary hover:text-primary">
                        <span class="flex items-center gap-3">
                            <x-lucide-compass class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                            <span>Tips Karier Lokal Jambi</span>
                        </span>
                        <x-lucide-chevron-right class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                    </a>

                    @if (\App\Models\Setting::isCvEnabled())
                        <a href="{{ route('career.cv') }}" class="flex min-h-[48px] items-center justify-between gap-3 rounded-[10px] border border-border bg-white px-4 py-3 text-sm font-medium text-ink transition-colors duration-150 hover:border-primary hover:text-primary">
                            <span class="flex items-center gap-3">
                                <x-lucide-file-check class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                                <span>Sesuaikan CV ATS</span>
                            </span>
                            <x-lucide-chevron-right class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    </div>

    <div class="mx-auto max-w-[1600px] px-4 pt-2 sm:px-6">
        <x-sponsor-slot placement="homepage" />
    </div>
</x-layouts.app>
