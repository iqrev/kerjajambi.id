@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogType' => 'website',
    'seo' => null,
])

@php
    $resolvedTitle = $seo['title'] ?? $title ?? 'KerjaJambi | Lowongan Kerja Provinsi Jambi Terbaru & Terpercaya';
    $resolvedDescription = $seo['description'] ?? $description ?? 'Portal lowongan kerja lokal Kota Jambi dan 11 Kabupaten/Kota di Provinsi Jambi yang terstruktur, terkurasi, serta langsung terhubung ke kontak resmi.';
    $resolvedCanonical = $seo['canonical'] ?? $canonical ?? url()->current();
    $resolvedOgType = $seo['og_type'] ?? $ogType;
    $resolvedOgImage = $seo['og_image'] ?? asset('images/logo-kerjajambi.png');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('color-scheme');
                var meta = document.querySelector('meta[name="color-scheme"]');
                if (meta) {
                    meta.content = stored === 'light' || stored === 'dark' ? stored : 'light dark';
                }
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var isDark = stored ? stored === 'dark' : prefersDark;
                document.documentElement.classList.toggle('dark', isDark);
            } catch (e) {}
        })();
    </script>
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    @if (! empty($seo['robots']))
        <meta name="robots" content="{{ $seo['robots'] }}">
    @endif
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDescription }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    <meta property="og:site_name" content="KerjaJambi">
    <meta property="og:image" content="{{ $resolvedOgImage }}">
    <meta property="og:image:alt" content="{{ $resolvedTitle }}">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    <meta name="twitter:image:alt" content="{{ $resolvedTitle }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('jsonld')
</head>
<body class="min-h-screen bg-background text-ink antialiased flex flex-col">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-[8px] focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <header
        x-data="{ mobileMenuOpen: false, savedDrawerOpen: false }"
        @keydown.escape.window="mobileMenuOpen = false; savedDrawerOpen = false"
        class="sticky top-0 z-40 border-b border-border bg-white"
    >
        <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" aria-label="Beranda KerjaJambi" class="inline-flex min-h-[44px] items-center">
                <img
                    src="{{ asset('images/logo-kerjajambi.png') }}"
                    alt="KerjaJambi.id"
                    width="180"
                    height="36"
                    class="h-8 w-auto sm:h-9 dark:rounded-[8px] dark:bg-white/95 dark:px-2 dark:py-0.5"
                >
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex md:items-center md:gap-6">
                <a
                    href="{{ route('home') }}"
                    class="text-sm font-medium transition-colors duration-150 {{ request()->routeIs('home') ? 'text-primary' : 'text-[#475569] hover:text-ink' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('jobs.index') }}"
                    class="text-sm font-medium transition-colors duration-150 {{ request()->routeIs('jobs.*') ? 'text-primary' : 'text-[#475569] hover:text-ink' }}"
                >
                    Cari Loker
                </a>
                <a
                    href="{{ route('articles.index') }}"
                    class="text-sm font-medium transition-colors duration-150 {{ request()->routeIs('articles.*') ? 'text-primary' : 'text-[#475569] hover:text-ink' }}"
                >
                    Blog
                </a>
                @if (\App\Models\Setting::isCvEnabled())
                    <a
                        href="{{ route('career.cv') }}"
                        class="text-sm font-medium transition-colors duration-150 {{ request()->routeIs('career.*') ? 'text-primary' : 'text-[#475569] hover:text-ink' }}"
                    >
                        Cek CV
                    </a>
                @endif
            </nav>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    x-data="{
                        isDark: document.documentElement.classList.contains('dark'),
                        init() {
                            const mq = window.matchMedia('(prefers-color-scheme: dark)');
                            const sync = () => {
                                let stored = null;
                                try { stored = localStorage.getItem('color-scheme'); } catch (e) {}
                                const meta = document.querySelector('meta[name=color-scheme]');
                                if (meta) meta.content = stored === 'light' || stored === 'dark' ? stored : 'light dark';
                                this.isDark = stored ? stored === 'dark' : mq.matches;
                                document.documentElement.classList.toggle('dark', this.isDark);
                            };
                            mq.addEventListener('change', sync);
                            window.addEventListener('storage', (e) => {
                                if (e.key === 'color-scheme') sync();
                            });
                        },
                        toggle() {
                            const mq = window.matchMedia('(prefers-color-scheme: dark)');
                            const target = this.isDark ? 'light' : 'dark';
                            const systemScheme = mq.matches ? 'dark' : 'light';
                            try {
                                if (target === systemScheme) {
                                    localStorage.removeItem('color-scheme');
                                } else {
                                    localStorage.setItem('color-scheme', target);
                                }
                            } catch (e) {}
                            const meta = document.querySelector('meta[name=color-scheme]');
                            if (meta) meta.content = target === systemScheme ? 'light dark' : target;
                            this.isDark = target === 'dark';
                            document.documentElement.classList.toggle('dark', this.isDark);
                        }
                    }"
                    @click="toggle()"
                    :aria-label="isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
                    :title="isDark ? 'Mode Terang' : 'Mode Gelap'"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[8px] border border-border bg-white text-ink transition-colors duration-150 hover:bg-surface"
                >
                    <x-lucide-sun x-show="isDark" x-cloak class="h-5 w-5 text-warning" aria-hidden="true" />
                    <x-lucide-moon x-show="!isDark" class="h-5 w-5 text-[#475569]" aria-hidden="true" />
                </button>

                <button
                    type="button"
                    x-data
                    @click="savedDrawerOpen = true"
                    aria-label="Buka loker tersimpan"
                    title="Loker Tersimpan"
                    class="relative inline-flex h-11 w-11 items-center justify-center rounded-[8px] border border-border bg-white text-ink transition-colors duration-150 hover:bg-surface"
                >
                    <x-lucide-bookmark class="h-5 w-5 text-[#475569]" aria-hidden="true" />
                    <span
                        x-show="$store.savedJobs && $store.savedJobs.items.length > 0"
                        x-cloak
                        x-text="$store.savedJobs ? $store.savedJobs.items.length : 0"
                        class="absolute -right-1 -top-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-primary px-1 text-[11px] font-semibold text-white"
                    ></span>
                </button>

                <a
                    href="{{ route('employer.create') }}"
                    class="hidden sm:inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    Pasang Loker
                </a>

                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[8px] border border-border bg-white text-ink hover:bg-surface md:hidden"
                >
                    <x-lucide-menu x-show="!mobileMenuOpen" class="h-5 w-5" aria-hidden="true" />
                    <x-lucide-x x-show="mobileMenuOpen" x-cloak class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <div
            id="mobile-nav-drawer"
            x-show="mobileMenuOpen"
            x-cloak
            class="fixed inset-0 z-50 md:hidden"
            role="dialog"
            aria-modal="true"
            aria-label="Menu navigasi"
        >
            <div class="fixed inset-0 bg-[#0F172A]/50" @click="mobileMenuOpen = false" aria-hidden="true"></div>
            <div class="fixed inset-y-0 right-0 flex w-full max-w-xs flex-col border-l border-border bg-white p-4">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <img
                        src="{{ asset('images/logo-kerjajambi.png') }}"
                        alt="KerjaJambi.id"
                        class="h-7 w-auto dark:rounded-[8px] dark:bg-white/95 dark:px-2 dark:py-0.5"
                    >
                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                        aria-label="Tutup menu navigasi"
                    >
                        <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>

                <nav aria-label="Navigasi mobile" class="mt-4 flex flex-col gap-1">
                    <a
                        href="{{ route('home') }}"
                        @click="mobileMenuOpen = false"
                        class="flex min-h-[44px] items-center rounded-[8px] px-3 text-base font-medium {{ request()->routeIs('home') ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('jobs.index') }}"
                        @click="mobileMenuOpen = false"
                        class="flex min-h-[44px] items-center rounded-[8px] px-3 text-base font-medium {{ request()->routeIs('jobs.*') ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface' }}"
                    >
                        Cari Loker
                    </a>
                    <a
                        href="{{ route('articles.index') }}"
                        @click="mobileMenuOpen = false"
                        class="flex min-h-[44px] items-center rounded-[8px] px-3 text-base font-medium {{ request()->routeIs('articles.*') ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface' }}"
                    >
                        Blog
                    </a>
                    <a
                        href="{{ route('employer.create') }}"
                        @click="mobileMenuOpen = false"
                        class="flex min-h-[44px] items-center rounded-[8px] px-3 text-base font-medium {{ request()->routeIs('employer.*') ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface' }}"
                    >
                        Pasang Loker
                    </a>
                    @if (\App\Models\Setting::isCvEnabled())
                        <a
                            href="{{ route('career.cv') }}"
                            @click="mobileMenuOpen = false"
                            class="flex min-h-[44px] items-center rounded-[8px] px-3 text-base font-medium {{ request()->routeIs('career.*') ? 'bg-[#EFF6FF] text-primary' : 'text-ink hover:bg-surface' }}"
                        >
                            Cek CV
                        </a>
                    @endif
                </nav>

                <div class="mt-6 border-t border-border pt-4">
                    <a
                        href="{{ route('employer.create') }}"
                        @click="mobileMenuOpen = false"
                        class="flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover"
                    >
                        Pasang Loker Sekarang
                    </a>
                </div>
            </div>
        </div>

        {{-- Saved Jobs Drawer --}}
        <div
            x-show="savedDrawerOpen"
            x-cloak
            class="fixed inset-0 z-50"
            role="dialog"
            aria-modal="true"
            aria-label="Loker Tersimpan"
        >
            <div class="fixed inset-0 bg-[#0F172A]/50" @click="savedDrawerOpen = false" aria-hidden="true"></div>
            <div class="fixed inset-y-0 right-0 flex w-full max-w-sm flex-col border-l border-border bg-white p-5">
                <div class="flex items-center justify-between border-b border-border pb-3">
                    <div>
                        <h2 class="text-base font-semibold text-ink">Loker Tersimpan</h2>
                        <p class="text-xs text-[#475569]">Tersimpan di browser perangkat ini.</p>
                    </div>
                    <button
                        type="button"
                        @click="savedDrawerOpen = false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                        aria-label="Tutup daftar loker tersimpan"
                    >
                        <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>

                <div class="mt-4 flex-1 overflow-y-auto space-y-3" x-data>
                    <template x-if="!$store.savedJobs || $store.savedJobs.items.length === 0">
                        <div class="rounded-[10px] border border-border bg-surface p-6 text-center">
                            <p class="text-sm font-medium text-ink">Belum ada loker tersimpan</p>
                            <p class="mt-1 text-xs text-[#475569]">Klik ikon simpan pada kartu loker untuk menandai lowongan yang ingin dilamar nanti.</p>
                        </div>
                    </template>

                    <template x-for="item in ($store.savedJobs ? $store.savedJobs.items : [])" :key="item.slug">
                        <div class="flex items-start justify-between gap-3 rounded-[10px] border border-border bg-surface p-3.5">
                            <a :href="item.url" @click="savedDrawerOpen = false" class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-ink hover:text-primary" x-text="item.title"></p>
                                <p class="mt-0.5 truncate text-xs text-[#475569]" x-text="item.company"></p>
                                <p class="mt-0.5 truncate text-[11px] text-muted" x-text="item.location"></p>
                            </a>
                            <button
                                type="button"
                                @click="$store.savedJobs.remove(item.slug)"
                                aria-label="Hapus dari tersimpan"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-[6px] border border-border bg-white text-muted hover:text-danger"
                            >
                                <x-lucide-trash-2 class="h-4 w-4" aria-hidden="true" />
                            </button>
                        </div>
                    </template>
                </div>

                <div class="mt-4 border-t border-border pt-3" x-data x-show="$store.savedJobs && $store.savedJobs.items.length > 0" x-cloak>
                    <button
                        type="button"
                        @click="$store.savedJobs.clear()"
                        class="inline-flex min-h-[40px] w-full items-center justify-center rounded-[8px] border border-border bg-white text-xs font-medium text-danger hover:bg-surface"
                    >
                        Hapus Semua Tersimpan
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-12 border-t border-border bg-surface">
        <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <img
                        src="{{ asset('images/logo-kerjajambi.png') }}"
                        alt="KerjaJambi.id"
                        class="h-7 w-auto dark:rounded-[8px] dark:bg-white/95 dark:px-2 dark:py-0.5"
                    >
                    <p class="mt-3 text-sm leading-relaxed text-[#475569]">
                        Direktori lowongan kerja lokal Kota Jambi dan area penyangga yang terstruktur, terkurasi, dan bebas pungutan biaya bagi pelamar.
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-ink">Navigasi Utama</h2>
                    <ul class="mt-3 space-y-2 text-sm text-[#475569]">
                        <li><a href="{{ route('jobs.index') }}" class="hover:text-primary">Cari Loker di Jambi</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-primary">Blog &amp; Artikel Karier</a></li>
                        <li><a href="{{ route('pages.post-job') }}" class="hover:text-primary">Untuk Perusahaan</a></li>
                        <li><a href="{{ route('employer.create') }}" class="hover:text-primary">Pasang Loker Perusahaan &amp; Usaha</a></li>
                        @if (\App\Models\Setting::isCvEnabled())
                            <li><a href="{{ route('career.cv') }}" class="hover:text-primary">Sesuaikan CV ATS</a></li>
                        @endif
                        <li><a href="{{ route('pages.guide') }}" class="hover:text-primary">Panduan Melamar Kerja</a></li>
                        <li><a href="{{ route('pages.tips') }}" class="hover:text-primary">Tips Karier Lokal</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-ink">Informasi dan Kepatuhan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-[#475569]">
                        <li><a href="{{ route('pages.about') }}" class="hover:text-primary">Tentang KerjaJambi</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-primary">Kebijakan Privasi (UU PDP)</a></li>
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-primary">Syarat dan Ketentuan</a></li>
                        <li><a href="{{ route('pages.faq') }}" class="hover:text-primary">FAQ</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-primary">Kontak Resmi</a></li>
                    </ul>
                </div>
            </div>

            @php
                $footerPromoService = app(\App\Services\Promo\EcosystemPromoService::class);
                $footerPromoEnabled = $footerPromoService->isEnabled();
            @endphp
            <div class="mt-8 border-t border-border pt-6 text-xs text-[#475569] sm:flex sm:items-center sm:justify-between">
                <p>
                    &copy; {{ date('Y') }} KerjaJambi oleh
                    @if ($footerPromoEnabled)
                        <a
                            href="{{ $footerPromoService->buildWebsiteUrl('footer') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-ink hover:text-primary"
                        >
                            PT Swarnatech Solutions Indonesia
                        </a>.
                    @else
                        PT Swarnatech Solutions Indonesia.
                    @endif
                </p>
                <p class="mt-2 sm:mt-0">
                    Kota Jambi dan area penyangga.
                    @if ($footerPromoEnabled)
                        <a
                            href="{{ $footerPromoService->buildWebsiteUrl('footer') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="ml-2 font-medium text-primary hover:underline"
                        >
                            Jasa Pembuatan Website
                        </a>
                    @endif
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('savedJobs', {
                items: (() => {
                    try {
                        const raw = localStorage.getItem('kerjajambi_saved_jobs');
                        const parsed = raw ? JSON.parse(raw) : [];
                        return Array.isArray(parsed) ? parsed : [];
                    } catch (e) {
                        return [];
                    }
                })(),
                persist() {
                    try {
                        localStorage.setItem('kerjajambi_saved_jobs', JSON.stringify(this.items));
                    } catch (e) {}
                },
                has(slug) {
                    return this.items.some((item) => item.slug === slug);
                },
                toggle(job) {
                    if (this.has(job.slug)) {
                        this.remove(job.slug);
                    } else {
                        this.items.unshift(job);
                        this.persist();
                    }
                },
                remove(slug) {
                    this.items = this.items.filter((item) => item.slug !== slug);
                    this.persist();
                },
                clear() {
                    this.items = [];
                    this.persist();
                },
            });
        });
    </script>
    @livewireScripts
</body>
</html>
