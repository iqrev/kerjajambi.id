<x-layouts.app :seo="$seo">
    <div
        x-data="{ filterDrawerOpen: false }"
        @keydown.escape.window="filterDrawerOpen = false"
        class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6"
    >
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Cari Loker']]" />

        <div class="border-b border-border pb-6">
            <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">
                Lowongan Kerja di Jambi
            </h1>
            <p class="mt-2 text-sm text-[#475569] md:text-base">
                Temukan lowongan aktif di seluruh kabupaten dan kota Provinsi Jambi sesuai posisi, kecamatan, pendidikan, dan jenis kerja.
            </p>

            <search class="mt-5">
                <form action="{{ route('jobs.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                    @foreach (['city', 'district', 'category', 'education', 'job_type', 'salary_disclosed', 'sort'] as $keepKey)
                        @if (! empty($filters[$keepKey]))
                            <input type="hidden" name="{{ $keepKey }}" value="{{ $filters[$keepKey] }}">
                        @endif
                    @endforeach

                    <div class="flex-1">
                        <label for="listing-search-q" class="sr-only">Cari kata kunci lowongan</label>
                        <input
                            id="listing-search-q"
                            type="search"
                            name="q"
                            value="{{ $filters['q'] ?? '' }}"
                            placeholder="Cari posisi, keahlian, atau nama perusahaan..."
                            autocorrect="off"
                            autocapitalize="none"
                            spellcheck="false"
                            class="h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                        >
                    </div>

                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover sm:flex-none"
                        >
                            Cari
                        </button>

                        <button
                            type="button"
                            @click="filterDrawerOpen = true"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface lg:hidden"
                        >
                            <x-lucide-sliders-horizontal class="h-4 w-4" aria-hidden="true" />
                            <span>Filter</span>
                        </button>
                    </div>
                </form>
            </search>

            @php
                $categoriesWithJobs = $categories->filter(fn ($cat) => ($cat->jobs_count ?? 0) > 0);
                $selectedCategory = $filters['category'] ?? null;
                $baseQuery = collect($filters)->except(['category'])->filter(fn ($v) => $v !== null && $v !== '')->all();
            @endphp

            @if ($categoriesWithJobs->isNotEmpty())
                <div class="mt-4" aria-label="Filter cepat berdasarkan bidang pekerjaan">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#475569]">Pilih Bidang Pekerjaan</p>
                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('jobs.index', $baseQuery) }}"
                            class="inline-flex min-h-[36px] items-center rounded-full border px-3.5 text-xs font-medium transition-colors duration-150 {{ empty($selectedCategory) ? 'border-primary bg-primary text-white' : 'border-border bg-white text-ink hover:border-primary/40 hover:bg-surface' }}"
                        >
                            Semua Bidang
                        </a>
                        @foreach ($categoriesWithJobs as $cat)
                            @php
                                $isActiveCat = $selectedCategory === $cat->slug;
                                $catQuery = array_merge($baseQuery, ['category' => $cat->slug]);
                            @endphp
                            <a
                                href="{{ route('jobs.index', $catQuery) }}"
                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-full border px-3.5 text-xs font-medium transition-colors duration-150 {{ $isActiveCat ? 'border-primary bg-primary text-white' : 'border-border bg-white text-ink hover:border-primary/40 hover:bg-surface' }}"
                            >
                                <span>{{ $cat->name }}</span>
                                <span class="tabular-nums opacity-75">({{ $cat->jobs_count }})</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-6 grid gap-8 lg:grid-cols-[280px_minmax(0,1fr)]">
            <aside class="hidden space-y-6 lg:block" aria-label="Filter lowongan desktop">
                <div class="rounded-[12px] border border-border bg-surface p-5">
                    <h2 class="border-b border-border pb-3 text-base font-semibold text-ink">Filter Pencarian</h2>
                    <div class="mt-4">
                        @include('jobs.partials.filter-fields', [
                            'action' => route('jobs.index'),
                            'filters' => $filters,
                            'cities' => $cities,
                            'districts' => $districts,
                            'categories' => $categories,
                            'educationLevels' => $educationLevels,
                            'jobTypes' => $jobTypes,
                            'idPrefix' => 'desktop-filter',
                        ])
                    </div>
                </div>

                <x-sponsor-slot placement="job_listing" />
            </aside>

            <div>
                <div class="mb-5">
                    <x-sponsor-slot placement="job_listing_top" />
                </div>

                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-medium text-[#475569] tabular-nums">
                        Menampilkan {{ $jobs->total() }} lowongan
                    </p>
                </div>

                @if ($jobs->isNotEmpty())
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($jobs as $job)
                            <x-job-card :job="$job" />
                            @if ($loop->iteration === 4)
                                <div class="md:col-span-2">
                                    <x-sponsor-slot placement="job_listing_in_feed" />
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $jobs->links('components.pagination') }}
                    </div>
                @else
                    <x-empty-state
                        title="Belum ada lowongan yang sesuai dengan pencarianmu."
                        description="Coba ubah kata kunci atau reset filter lokasi dan kategori untuk melihat posisi lain yang masih aktif."
                        action-label="Hapus Filter"
                        :action-url="route('jobs.index')"
                    />
                @endif
            </div>
        </div>

        <div
            x-show="filterDrawerOpen"
            x-cloak
            class="fixed inset-0 z-50 lg:hidden"
            role="dialog"
            aria-modal="true"
            aria-label="Filter lowongan"
        >
            <div class="fixed inset-0 bg-[#0F172A]/50" @click="filterDrawerOpen = false" aria-hidden="true"></div>
            <div class="fixed inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-y-auto overscroll-contain border-l border-border bg-white p-5">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <h2 class="text-base font-semibold text-ink">Filter Lowongan</h2>
                    <button
                        type="button"
                        @click="filterDrawerOpen = false"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                        aria-label="Tutup filter"
                    >
                        <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>

                <div class="mt-4">
                    @include('jobs.partials.filter-fields', [
                        'action' => route('jobs.index'),
                        'filters' => $filters,
                        'cities' => $cities,
                        'districts' => $districts,
                        'categories' => $categories,
                        'educationLevels' => $educationLevels,
                        'jobTypes' => $jobTypes,
                        'idPrefix' => 'mobile-filter',
                    ])
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
