<x-layouts.app :seo="$seo">
    @push('jsonld')
        @if (! empty($seo['breadcrumbs_jsonld']))
            <script type="application/ld+json">{!! json_encode($seo['breadcrumbs_jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    @endpush

    @php
        $sampleDistricts = $cityDistricts->take(5)->pluck('name')->implode(', ');
    @endphp

    <div
        x-data="{ filterDrawerOpen: false }"
        @keydown.escape.window="filterDrawerOpen = false"
        class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6"
    >
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Cari Loker', 'url' => route('jobs.index')],
            ['label' => $cityName],
        ]" />

        <div class="border-b border-border pb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">
                        Lowongan Kerja {{ $cityName }}
                    </h1>
                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-[#475569] md:text-base">
                        Daftar loker terbaru di wilayah {{ $cityName }}, Provinsi Jambi{{ $sampleDistricts !== '' ? ', mencakup kecamatan '.$sampleDistricts.', dan sekitarnya' : '' }}. Setiap lowongan dikurasi sebelum tayang dan langsung mengarah ke kontak resmi perusahaan.
                    </p>
                </div>

                <a
                    href="{{ route('jobs.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
                >
                    <span>Lihat semua lowongan Provinsi Jambi</span>
                    <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                </a>
            </div>

            @if ($cityDistricts->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($cityDistricts->take(8) as $district)
                        <a
                            href="{{ route('jobs.city', ['citySlug' => $citySlug, 'district' => $district->slug]) }}"
                            class="inline-flex min-h-[36px] items-center rounded-[8px] border px-3 text-xs font-medium transition-colors duration-150 {{ ($filters['district'] ?? '') === $district->slug ? 'border-primary bg-[#EFF6FF] text-primary' : 'border-border bg-surface text-[#334155] hover:border-[#CBD5E1]' }}"
                        >
                            Kec. {{ $district->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="mt-4 lg:hidden">
                <button
                    type="button"
                    @click="filterDrawerOpen = true"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface"
                >
                    <x-lucide-sliders-horizontal class="h-4 w-4" aria-hidden="true" />
                    <span>Filter Kecamatan dan Kategori</span>
                </button>
            </div>
        </div>

        <div class="mt-6 grid gap-8 lg:grid-cols-[280px_minmax(0,1fr)]">
            <aside class="hidden lg:block" aria-label="Filter wilayah desktop">
                <div class="rounded-[12px] border border-border bg-surface p-5">
                    <h2 class="border-b border-border pb-3 text-base font-semibold text-ink">Filter {{ $cityName }}</h2>
                    <div class="mt-4">
                        @include('jobs.partials.filter-fields', [
                            'action' => route('jobs.city', $citySlug),
                            'filters' => $filters,
                            'cities' => $cities,
                            'districts' => $cityDistricts,
                            'categories' => $categories,
                            'educationLevels' => $educationLevels,
                            'jobTypes' => $jobTypes,
                            'hideCity' => true,
                            'idPrefix' => 'city-desktop-filter',
                        ])
                    </div>
                </div>
            </aside>

            <div>
                <p class="mb-4 text-sm font-medium text-[#475569] tabular-nums">
                    Menampilkan {{ $jobs->total() }} lowongan
                </p>

                @if ($jobs->isNotEmpty())
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($jobs as $job)
                            <x-job-card :job="$job" />
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $jobs->links('components.pagination') }}
                    </div>
                @else
                    <x-empty-state
                        title="Belum ada lowongan aktif di wilayah ini."
                        description="Belum ada lowongan yang sesuai pada kombinasi filter ini. Kamu bisa membuka seluruh direktori loker Provinsi Jambi."
                        action-label="Lihat Semua Loker Jambi"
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
            aria-label="Filter wilayah"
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
                        'action' => route('jobs.city', $citySlug),
                        'filters' => $filters,
                        'cities' => $cities,
                        'districts' => $cityDistricts,
                        'categories' => $categories,
                        'educationLevels' => $educationLevels,
                        'jobTypes' => $jobTypes,
                        'hideCity' => true,
                        'idPrefix' => 'city-mobile-filter',
                    ])
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>