<x-layouts.app :seo="$seo">
    @push('jsonld')
        @if (! empty($seo['breadcrumbs_jsonld']))
            <script type="application/ld+json">{!! json_encode($seo['breadcrumbs_jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
        @if (! empty($seo['job_posting_jsonld']))
            <script type="application/ld+json">{!! json_encode($seo['job_posting_jsonld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    @endpush

    @php
        $salaryText = $job->formattedSalary();
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-8 pb-24 sm:px-6 md:pb-12">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Cari Loker', 'url' => route('jobs.index')],
            ['label' => $job->title],
        ]" />

        @if ($isExpired)
            <div class="mb-6 rounded-[12px] border border-border bg-surface p-4 md:p-5" role="status">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge variant="expired" />
                    <p class="text-sm font-semibold text-ink">Lowongan ini sudah kedaluwarsa dan ditutup.</p>
                </div>
                <p class="mt-1.5 text-sm text-[#475569]">
                    Batas penerimaan lamaran telah berakhir pada {{ ($job->expires_at ?? $job->updated_at)?->translatedFormat('d M Y') }}. Tombol lamaran dinonaktifkan. Lihat rekomendasi lowongan aktif di bagian bawah halaman ini.
                </p>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[minmax(0,760px)_minmax(0,1fr)] lg:items-start">
            <div class="space-y-6">
                {{-- Blok A: Job Header --}}
                <div class="md:sticky md:top-16 md:z-20 md:-mx-1 md:bg-background md:px-1 md:pt-3 md:pb-2">
                    <section class="rounded-[12px] border border-border bg-white p-5 md:p-6 md:shadow-[0_6px_18px_-8px_rgba(15,23,42,0.12)]">
                    <div class="flex items-start gap-4">
                        @if ($job->company?->logo)
                            <img
                                src="{{ asset('storage/'.$job->company->logo) }}"
                                alt="Logo {{ $job->company->name }}"
                                width="56"
                                height="56"
                                class="h-14 w-14 shrink-0 rounded-[10px] border border-border object-cover"
                            >
                        @else
                            <div
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-[10px] border border-border bg-surface text-base font-bold text-ink"
                                aria-hidden="true"
                            >
                                {{ $job->companyInitials() }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($isExpired)
                                    <x-badge variant="expired" />
                                @elseif ($job->isFeaturedActive())
                                    <x-badge variant="featured" />
                                @endif

                                @if ($job->is_verified)
                                    <x-badge variant="verified" />
                                @endif

                                @if ($job->is_urgent && ! $isExpired)
                                    <x-badge variant="urgent" />
                                @endif
                            </div>

                            <h1 class="mt-2 text-[24px] font-bold leading-tight text-ink md:text-[32px]">
                                {{ $job->title }}
                            </h1>

                            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-[#475569]">
                                <span class="font-medium text-ink">{{ $job->company?->name ?? 'Perusahaan Lokal Jambi' }}</span>
                                <span class="inline-flex items-center gap-1">
                                    <x-lucide-map-pin class="h-4 w-4 text-muted" aria-hidden="true" />
                                    <span>{{ $job->shortLocation() }}</span>
                                </span>
                                @if ($job->published_at)
                                    <span class="inline-flex items-center gap-1">
                                        <x-lucide-calendar class="h-4 w-4 text-muted" aria-hidden="true" />
                                        <span>Tayang {{ $job->published_at->translatedFormat('d M Y') }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    </section>
                </div>

                {{-- Blok B: Job Information --}}
                <section class="rounded-[12px] border border-border bg-white p-5 md:p-6">
                    <h2 class="text-lg font-semibold text-ink">Informasi Lowongan</h2>

                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Kategori</dt>
                            <dd class="mt-1 text-sm font-medium text-ink">{{ $job->category?->name ?? 'Umum' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Pendidikan Minimal</dt>
                            <dd class="mt-1 text-sm font-medium text-ink">{{ $job->education?->label() ?? 'Semua Jenjang' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Tipe Pekerjaan</dt>
                            <dd class="mt-1 text-sm font-medium text-ink">{{ $job->job_type?->label() ?? 'Full Time' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Sistem Kerja</dt>
                            <dd class="mt-1 text-sm font-medium text-ink">{{ $job->work_system?->label() ?? 'On-site' }}</dd>
                        </div>

                        @if ($job->working_hours)
                            <div>
                                <dt class="text-xs font-medium text-[#475569]">Jam Kerja / Shift</dt>
                                <dd class="mt-1 text-sm font-medium text-ink">{{ $job->working_hours }}</dd>
                            </div>
                        @endif

                        @if ($salaryText)
                            <div>
                                <dt class="text-xs font-medium text-[#475569]">Rentang Gaji</dt>
                                <dd class="mt-1 text-sm font-semibold text-ink tabular-nums">{{ $salaryText }}</dd>
                            </div>
                        @endif

                        @if ($job->expires_at)
                            <div>
                                <dt class="text-xs font-medium text-[#475569]">Batas Lamaran</dt>
                                <dd class="mt-1 text-sm font-medium text-ink">{{ $job->expires_at->translatedFormat('d M Y') }}</dd>
                            </div>
                        @endif

                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Kebutuhan Posisi</dt>
                            <dd class="mt-1 text-sm font-medium text-ink tabular-nums">{{ $job->vacancies }} orang</dd>
                        </div>

                        <div class="sm:col-span-2 border-t border-border pt-4">
                            <dt class="text-xs font-medium text-[#475569]">Lokasi Penempatan Lengkap</dt>
                            <dd class="mt-1 space-y-1 text-sm text-ink">
                                <p class="font-medium">{{ $job->fullLocation() }}</p>
                                @if ($job->district)
                                    <p class="text-xs text-[#475569]">
                                        Kabupaten/Kota: {{ $job->district->city }} | Kecamatan: {{ $job->district->name }}@if ($job->village) | Kelurahan/Desa: {{ $job->village }}@endif
                                    </p>
                                @endif
                                @if ($mapUrl = $job->safeMapUrl())
                                    <div class="pt-1.5">
                                        <a
                                            href="{{ $mapUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex min-h-[36px] items-center gap-1.5 rounded-[8px] border border-border bg-surface px-3 text-xs font-medium text-primary hover:bg-[#EFF6FF]"
                                        >
                                            <x-lucide-map-pin class="h-3.5 w-3.5" aria-hidden="true" />
                                            <span>Buka di Google Maps</span>
                                        </a>
                                    </div>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                {{-- Blok C: Job Description & Requirements --}}
                <section class="rounded-[12px] border border-border bg-white p-5 md:p-6 space-y-6">
                    <div>
                        <h2 class="text-lg font-semibold text-ink">Deskripsi Pekerjaan</h2>
                        <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#334155]">{{ $job->description }}</div>
                    </div>

                    @if ($job->responsibilities)
                        <div class="border-t border-border pt-5">
                            <h3 class="text-base font-semibold text-ink">Tanggung Jawab</h3>
                            <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#334155]">{{ $job->responsibilities }}</div>
                        </div>
                    @endif

                    @if ($job->requirements)
                        @php
                            $requirementPoints = collect(preg_split('/\r\n|\r|\n/', trim($job->requirements)))
                                ->map(fn (string $point): string => trim(preg_replace('/^[\s•*]+/', '', $point)))
                                ->filter();
                        @endphp
                        <div class="border-t border-border pt-5">
                            <h3 class="text-base font-semibold text-ink">Kualifikasi dan Persyaratan</h3>
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-relaxed text-[#334155]">
                                @foreach ($requirementPoints as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($job->apply_instructions)
                        <div class="border-t border-border pt-5">
                            <h3 class="text-base font-semibold text-ink">Cara Melamar</h3>
                            <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#334155]">{{ $job->apply_instructions }}</div>
                        </div>
                    @endif
                </section>

                {{-- Blok D: Company Information --}}
                <section class="rounded-[12px] border border-border bg-white p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-ink">Informasi Perusahaan</h2>
                        @if ($job->company?->verification_status?->value === 'verified')
                            <x-badge variant="verified" />
                        @endif
                    </div>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Nama Perusahaan</dt>
                            <dd class="mt-0.5 font-medium text-ink">{{ $job->company?->name ?? 'Perusahaan Lokal Jambi' }}</dd>
                        </div>

                        @if ($job->company?->address || $job->address)
                            <div>
                                <dt class="text-xs font-medium text-[#475569]">Alamat Lokasi</dt>
                                <dd class="mt-0.5 text-[#334155]">{{ $job->address ?: $job->company?->address }}</dd>
                            </div>
                        @endif

                        @if ($job->company?->description)
                            <div>
                                <dt class="text-xs font-medium text-[#475569]">Tentang Perusahaan</dt>
                                <dd class="mt-0.5 leading-relaxed text-[#334155]">{{ $job->company->description }}</dd>
                            </div>
                        @endif

                        @if ($job->company?->website || $job->company?->instagram)
                            <div class="flex flex-wrap gap-4 pt-1">
                                @if ($job->company?->website)
                                    <a
                                        href="{{ $job->company->website }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                                    >
                                        <x-lucide-globe class="h-4 w-4" aria-hidden="true" />
                                        <span>Website Perusahaan</span>
                                    </a>
                                @endif

                                @if ($job->company?->instagram)
                                    <span class="inline-flex items-center gap-1.5 text-sm text-[#475569]">
                                        <x-lucide-at-sign class="h-4 w-4" aria-hidden="true" />
                                        <span>{{ $job->company->instagram }}</span>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </dl>
                </section>

                {{-- Blok E: Source & Verification --}}
                <section class="rounded-[12px] border border-border bg-surface p-5">
                    <h2 class="text-base font-semibold text-ink">Sumber dan Verifikasi</h2>
                    <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Ditambahkan oleh</dt>
                            <dd class="mt-0.5 font-medium text-ink">
                                {{ $job->source_type === \App\Enums\JobSourceType::Employer ? ($job->company?->name ?? 'Perusahaan') : 'Admin KerjaJambi.id' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-[#475569]">Verifikasi Terakhir</dt>
                            <dd class="mt-0.5 font-medium text-ink">
                                {{ ($job->verified_at ?? $job->published_at)?->translatedFormat('d M Y') ?? 'Terdaftar di sistem' }}
                            </dd>
                        </div>

                        @if ($job->source_url)
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium text-[#475569]">Tautan Sumber Asli</dt>
                                <dd class="mt-0.5 truncate">
                                    <a
                                        href="{{ $job->source_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer nofollow"
                                        class="text-primary hover:underline"
                                    >
                                        {{ $job->source_url }}
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </section>

                {{-- Blok F: Anti-Scam Notice --}}
                <section class="rounded-[12px] border border-[#FECACA] bg-[#FEF2F2] p-5" aria-label="Peringatan Keamanan Pelamar">
                    <div class="flex items-start gap-3">
                        <x-lucide-shield-alert class="mt-0.5 h-5 w-5 shrink-0 text-danger" aria-hidden="true" />
                        <div class="text-sm leading-relaxed text-[#991B1B]">
                            <p class="font-semibold">Peringatan Anti-Penipuan</p>
                            <p class="mt-1">
                                KerjaJambi tidak pernah meminta biaya kepada pencari kerja untuk melamar lowongan. Waspadai pihak yang meminta transfer uang dengan alasan administrasi atau seleksi.
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Sidebar Actions Desktop --}}
            <aside class="space-y-4 lg:sticky lg:top-[76px]" aria-label="Aksi lamaran">
                <div class="rounded-[12px] border border-border bg-white p-5 space-y-3">
                    <h2 class="text-base font-semibold text-ink">Kirim Lamaran</h2>

                    @if ($isExpired)
                        <button
                            type="button"
                            disabled
                            aria-disabled="true"
                            class="inline-flex min-h-[44px] w-full cursor-not-allowed items-center justify-center rounded-[8px] bg-[#E2E8F0] px-4 text-sm font-semibold text-[#64748B]"
                        >
                            Lowongan Sudah Tutup
                        </button>
                    @else
                        <a
                            href="{{ route('jobs.apply', $job->slug) }}"
                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                        >
                            <x-lucide-send class="h-4 w-4" aria-hidden="true" />
                            <span>Lamar Sekarang ({{ $job->apply_method?->label() }})</span>
                        </a>
                    @endif

                    @if (\App\Models\Setting::isAiEnabled())
                        @livewire('jobs.application-message-modal', ['jobId' => $job->id])
                    @endif

                    @if (\App\Models\Setting::isCvEnabled())
                        <a
                            href="{{ route('career.cv', ['job' => $job->slug]) }}"
                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
                        >
                            <x-lucide-file-check class="h-4 w-4" aria-hidden="true" />
                            <span>Sesuaikan CV</span>
                        </a>
                    @endif

                    @php
                        $shareText = "Lowongan {$job->title} di " . ($job->company?->name ?? 'Perusahaan Jambi') . " ({$job->shortLocation()}). Cek detailnya di " . route('jobs.show', $job->slug);
                        $waShareUrl = 'https://wa.me/?text=' . rawurlencode($shareText);
                    @endphp
                    <div
                        x-data="{
                            copiedLink: false,
                            jobData: @js([
                                'slug' => $job->slug,
                                'title' => $job->title,
                                'company' => $job->company?->name ?? 'Perusahaan Lokal Jambi',
                                'location' => $job->shortLocation(),
                                'url' => route('jobs.show', $job->slug),
                            ])
                        }"
                        class="space-y-2 pt-1"
                    >
                        <button
                            type="button"
                            @click="$store.savedJobs && $store.savedJobs.toggle(jobData)"
                            class="inline-flex min-h-[40px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-surface px-3 text-xs font-medium text-ink transition-colors duration-150 hover:border-primary/40"
                            :class="($store.savedJobs && $store.savedJobs.has(jobData.slug)) ? 'border-primary/40 bg-[#EFF6FF] text-primary' : ''"
                        >
                            <x-lucide-bookmark class="h-4 w-4" aria-hidden="true" />
                            <span x-text="($store.savedJobs && $store.savedJobs.has(jobData.slug)) ? 'Tersimpan di Favorit' : 'Simpan Loker'">Simpan Loker</span>
                        </button>

                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="{{ $waShareUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-[8px] border border-border bg-surface px-3 text-xs font-medium text-ink transition-colors duration-150 hover:border-primary/40"
                            >
                                <x-lucide-share-2 class="h-3.5 w-3.5 text-success" aria-hidden="true" />
                                <span>Bagikan WA</span>
                            </a>
                            <button
                                type="button"
                                @click="navigator.clipboard?.writeText(@js(route('jobs.show', $job->slug))); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                                class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-[8px] border border-border bg-surface px-3 text-xs font-medium text-ink transition-colors duration-150 hover:border-primary/40"
                            >
                                <x-lucide-link class="h-3.5 w-3.5 text-primary" aria-hidden="true" />
                                <span x-text="copiedLink ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                            </button>
                        </div>
                    </div>

                    <div class="border-t border-border pt-3">
                        @livewire('jobs.job-report-modal', ['jobId' => $job->id, 'jobTitle' => $job->title])
                    </div>
                </div>

                <x-sponsor-slot placement="job_detail" />
            </aside>
        </div>

        {{-- Related / Alternative Active Jobs --}}
        @if ($relatedJobs->isNotEmpty())
            <section class="mt-12 border-t border-border pt-8">
                <h2 class="text-[22px] font-semibold text-ink">
                    {{ $isExpired ? 'Rekomendasi Lowongan Aktif Lainnya' : 'Lowongan Terkait di Jambi' }}
                </h2>
                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    @foreach ($relatedJobs as $related)
                        <x-job-card :job="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Mobile Sticky Application Bar --}}
    <div class="fixed inset-x-0 bottom-0 z-30 border-t border-border bg-white px-4 py-3 md:hidden">
        <div class="mx-auto flex max-w-[1200px] items-center gap-2">
            @if ($isExpired)
                <button
                    type="button"
                    disabled
                    aria-disabled="true"
                    class="inline-flex min-h-[44px] flex-1 cursor-not-allowed items-center justify-center rounded-[8px] bg-[#E2E8F0] px-4 text-sm font-semibold text-[#64748B]"
                >
                    Lowongan Kedaluwarsa
                </button>
            @else
                <a
                    href="{{ route('jobs.apply', $job->slug) }}"
                    class="inline-flex min-h-[44px] flex-1 items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover"
                >
                    <x-lucide-send class="h-4 w-4" aria-hidden="true" />
                    <span>Lamar Sekarang</span>
                </a>
            @endif

            @if (\App\Models\Setting::isCvEnabled())
                <a
                    href="{{ route('career.cv', ['job' => $job->slug]) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-3 text-sm font-medium text-ink hover:bg-surface"
                >
                    Cek CV
                </a>
            @endif
        </div>
    </div>
</x-layouts.app>
