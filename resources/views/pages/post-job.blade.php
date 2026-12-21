<x-layouts.app :seo="$seo">
    @php
        $adminWaDigits = preg_replace('/[^0-9]/', '', (string) \App\Models\Setting::getValue('contact_whatsapp', '6281270001234'));
        $adminWaUrl = 'https://wa.me/'.$adminWaDigits.'?text='.rawurlencode('Halo Admin KerjaJambi, saya ingin pasang lowongan kerja untuk perusahaan kami.');
    @endphp
    <div class="bg-background">
        {{-- A. Hero Section --}}
        <section class="border-b border-border bg-surface/60">
            <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 md:py-16">
                <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pasang Lowongan']]" />

                <div class="mt-4 grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_420px]">
                    <div>
                        <p class="inline-flex items-center gap-2 rounded-full border border-border bg-white px-3 py-1 text-xs font-medium text-[#475569]">
                            <x-lucide-map-pin class="h-3.5 w-3.5 text-primary" aria-hidden="true" />
                            <span>Platform informasi lowongan kerja lokal Provinsi Jambi.</span>
                        </p>

                        <h1 class="mt-4 text-[30px] font-bold leading-tight tracking-tight text-ink sm:text-[38px] md:text-[42px]">
                            Publikasikan Lowongan Kerja Anda di Jambi.
                        </h1>

                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-[#475569] md:text-lg">
                            Hubungkan perusahaan Anda dengan pencari kerja di Provinsi Jambi melalui platform KerjaJambi.
                        </p>

                        <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a
                                href="#form-publikasi"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover sm:w-auto"
                            >
                                <span>Pasang Lowongan Sekarang</span>
                                <x-lucide-arrow-down class="h-4 w-4" aria-hidden="true" />
                            </a>
                            <a
                                href="#pilihan-publikasi"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface sm:w-auto"
                            >
                                Lihat Pilihan Publikasi
                            </a>
                            <a
                                href="{{ $adminWaUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink transition-colors duration-150 hover:border-primary/40 hover:bg-surface sm:w-auto"
                            >
                                <x-lucide-message-circle class="h-4 w-4 text-success" aria-hidden="true" />
                                <span>Chat Admin via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    {{-- Subtle Recruitment Preview Element --}}
                    <div class="rounded-[12px] border border-border bg-white p-5 shadow-[0_6px_20px_-8px_rgba(15,23,42,0.08)]" aria-hidden="true">
                        <div class="flex items-center justify-between border-b border-border pb-3">
                            <span class="text-xs font-semibold uppercase tracking-wide text-[#475569]">Pratinjau Tayangan Loker</span>
                            <span class="inline-flex items-center gap-1 rounded-full border border-border bg-surface px-2.5 py-0.5 text-[11px] font-medium text-success">
                                <x-lucide-shield-check class="h-3.5 w-3.5" />
                                Terverifikasi
                            </span>
                        </div>

                        <div class="mt-4 flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border bg-surface text-xs font-bold text-ink">
                                PT
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-base font-semibold text-ink">Staff Administrasi &amp; Keuangan</p>
                                <p class="mt-0.5 text-sm text-[#475569]">Perusahaan Lokal Jambi</p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-border pt-3 text-xs text-[#475569]">
                            <div class="flex items-center gap-1.5">
                                <x-lucide-map-pin class="h-3.5 w-3.5 text-muted" />
                                <span>Kota Jambi</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <x-lucide-briefcase class="h-3.5 w-3.5 text-muted" />
                                <span>Full Time</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <x-lucide-graduation-cap class="h-3.5 w-3.5 text-muted" />
                                <span>Minimal D3 / S1</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <x-lucide-send class="h-3.5 w-3.5 text-muted" />
                                <span>Kontak Resmi HRD</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- B. Benefits Section --}}
        <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 md:py-16">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[28px]">
                    Mengapa Memasang Lowongan di KerjaJambi?
                </h2>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-[10px] border border-border bg-white p-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-primary">
                        <x-lucide-map-pin class="h-5 w-5" aria-hidden="true" />
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-ink">Fokus Lokal</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Menjangkau pencari kerja di wilayah Provinsi Jambi.
                    </p>
                </div>

                <div class="rounded-[10px] border border-border bg-white p-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-primary">
                        <x-lucide-globe class="h-5 w-5" aria-hidden="true" />
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-ink">Publikasi Website</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Lowongan ditampilkan langsung di portal KerjaJambi.
                    </p>
                </div>

                <div class="rounded-[10px] border border-border bg-white p-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-primary">
                        <x-lucide-shield-check class="h-5 w-5" aria-hidden="true" />
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-ink">Proses Verifikasi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Informasi lowongan diperiksa sebelum dipublikasikan.
                    </p>
                </div>

                <div class="rounded-[10px] border border-border bg-white p-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-primary">
                        <x-lucide-layout-list class="h-5 w-5" aria-hidden="true" />
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-ink">Informasi Terstruktur</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Detail pekerjaan disajikan secara rapi dan mudah dipahami.
                    </p>
                </div>
            </div>
        </section>

        {{-- C. Publication Plans --}}
        <section id="pilihan-publikasi" class="scroll-mt-20 border-y border-border bg-surface/60 py-12 md:py-16">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[28px]">
                        Pilihan Publikasi
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569] md:text-base">
                        Pilih layanan publikasi yang sesuai dengan kebutuhan perusahaan Anda.
                    </p>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:max-w-4xl">
                    {{-- Regular Listing (Primary) --}}
                    <div class="flex flex-col justify-between rounded-[12px] border-2 border-primary bg-white p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-primary">Regular Listing</span>
                                <span class="rounded-full bg-[#EFF6FF] px-2.5 py-0.5 text-[11px] font-semibold text-primary">Pilihan Utama</span>
                            </div>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-ink">GRATIS</p>

                            <ul class="mt-5 space-y-2.5 border-t border-border pt-5 text-sm text-[#475569]">
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Publikasi lowongan di website KerjaJambi.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Halaman detail lowongan.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Nama dan logo perusahaan.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Informasi deskripsi dan persyaratan pekerjaan.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Informasi cara melamar.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                                    <span>Publikasi setelah proses verifikasi.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-6 pt-2">
                            <a
                                href="#form-publikasi"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                            >
                                Pilih Regular
                            </a>
                        </div>
                    </div>

                    {{-- Featured Listing (Secondary / Coming Soon) --}}
                    <div class="flex flex-col justify-between rounded-[12px] border border-border bg-surface p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-[#475569]">Featured Listing</span>
                                <span class="rounded-full border border-border bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#475569]">Segera Hadir</span>
                            </div>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-[#475569]">SEGERA HADIR</p>

                            <ul class="mt-5 space-y-2.5 border-t border-border pt-5 text-sm text-[#475569]">
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                                    <span>Seluruh fasilitas Regular Listing.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                                    <span>Penempatan khusus pada halaman pencarian.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                                    <span>Visibilitas tambahan di website KerjaJambi.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="mt-6 pt-2">
                            <button
                                type="button"
                                disabled
                                aria-disabled="true"
                                class="inline-flex min-h-[44px] w-full cursor-not-allowed items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-muted opacity-75"
                            >
                                Segera Hadir
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- D. How It Works --}}
        <section class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 md:py-16">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[28px]">
                    Cara Memasang Lowongan
                </h2>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <div class="rounded-[10px] border border-border bg-white p-5">
                    <span class="inline-flex h-8 items-center rounded-[6px] bg-[#EFF6FF] px-2.5 text-xs font-bold text-primary">01</span>
                    <h3 class="mt-3 text-base font-semibold text-ink">Isi Informasi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Lengkapi informasi perusahaan dan detail pekerjaan.
                    </p>
                </div>

                <div class="rounded-[10px] border border-border bg-white p-5">
                    <span class="inline-flex h-8 items-center rounded-[6px] bg-[#EFF6FF] px-2.5 text-xs font-bold text-primary">02</span>
                    <h3 class="mt-3 text-base font-semibold text-ink">Proses Pemeriksaan</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Pengajuan akan diperiksa oleh tim KerjaJambi.
                    </p>
                </div>

                <div class="rounded-[10px] border border-border bg-white p-5">
                    <span class="inline-flex h-8 items-center rounded-[6px] bg-[#EFF6FF] px-2.5 text-xs font-bold text-primary">03</span>
                    <h3 class="mt-3 text-base font-semibold text-ink">Lowongan Dipublikasikan</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Lowongan yang disetujui akan ditampilkan di website KerjaJambi.
                    </p>
                </div>
            </div>
        </section>

        {{-- E. Job Submission Form Section (Frontend-Only Multi-Step UI) --}}
        <section id="form-publikasi" class="scroll-mt-20 border-t border-border bg-surface/60 py-12 md:py-16">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mx-auto max-w-3xl">
                    <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[28px]">
                        Mulai Publikasikan Lowongan Anda
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569] md:text-base">
                        Lengkapi informasi berikut untuk mengajukan publikasi lowongan pekerjaan di KerjaJambi.
                    </p>

                    <div
                        x-data="postJobWizard(@js($districtsByCity))"
                        class="mt-8 rounded-[12px] border border-border bg-white p-5 sm:p-7"
                    >
                        {{-- Mock Submission Success State --}}
                        <template x-if="submitted">
                            <div class="space-y-5 py-4" role="status" aria-live="polite">
                                <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#DCFCE7] text-success">
                                    <x-lucide-check-circle-2 class="h-6 w-6" aria-hidden="true" />
                                </div>
                                <div>
                                    <span class="inline-block rounded border border-border bg-surface px-2.5 py-0.5 text-[11px] font-medium text-[#475569]">
                                        Simulasi Pengajuan Frontend
                                    </span>
                                    <h3 class="mt-2 text-xl font-bold text-ink">Pengajuan Lowongan Siap Ditinjau</h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                                        Data lowongan <strong class="text-ink" x-text="form.job_title || 'Posisi'"></strong> dari
                                        <strong class="text-ink" x-text="form.company_name || 'Perusahaan'"></strong> telah tersusun rapi pada pratinjau formulir ini. Halaman ini merupakan pratinjau antarmuka tanpa penyimpanan ke server.
                                    </p>
                                </div>
                                <div class="flex flex-col gap-3 border-t border-border pt-4 sm:flex-row">
                                    <button
                                        type="button"
                                        @click="submitted = false; step = 5;"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface"
                                    >
                                        Kembali ke Review
                                    </button>
                                    <button
                                        type="button"
                                        @click="resetForm()"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover"
                                    >
                                        Buat Pengajuan Baru
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- Multi-Step Form --}}
                        <div x-show="!submitted">
                            {{-- Progress Indicator --}}
                            <nav aria-label="Tahapan pengisian formulir" class="mb-6 border-b border-border pb-5">
                                <div class="mb-2 flex items-center justify-between text-xs font-medium text-[#475569]">
                                    <span x-text="`Langkah ${step} dari 5`"></span>
                                    <span x-text="stepLabels[step - 1]"></span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface">
                                    <div
                                        class="h-full rounded-full bg-primary transition-all duration-200"
                                        :style="`width: ${(step / 5) * 100}%`"
                                    ></div>
                                </div>

                                <ol class="mt-4 grid grid-cols-5 gap-2">
                                    <template x-for="(label, idx) in stepLabels" :key="idx">
                                        <li>
                                            <button
                                                type="button"
                                                @click="goToStep(idx + 1)"
                                                :disabled="idx + 1 > maxReachedStep"
                                                :aria-current="step === idx + 1 ? 'step' : null"
                                                class="flex w-full flex-col items-start rounded-[8px] border px-2.5 py-2 text-left text-xs transition-colors duration-150 disabled:cursor-not-allowed disabled:opacity-50"
                                                :class="step === idx + 1
                                                    ? 'border-primary bg-[#EFF6FF] font-semibold text-primary'
                                                    : (idx + 1 < step
                                                        ? 'border-border bg-surface font-medium text-ink hover:border-primary/40'
                                                        : 'border-border bg-white text-[#475569]')"
                                            >
                                                <span class="text-[11px]" x-text="`0${idx + 1}`"></span>
                                                <span class="mt-0.5 hidden truncate w-full sm:block" x-text="label"></span>
                                            </button>
                                        </li>
                                    </template>
                                </ol>
                            </nav>

                            {{-- Validation Error Summary --}}
                            <div
                                x-show="Object.keys(errors).length > 0"
                                x-cloak
                                role="alert"
                                class="mb-5 rounded-[8px] border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs text-[#991B1B]"
                            >
                                <p class="font-semibold">Mohon lengkapi kolom wajib yang ditandai sebelum melanjutkan.</p>
                            </div>

                            <form @submit.prevent="submitMock" novalidate>
                                {{-- Step 1: Informasi Perusahaan --}}
                                <div x-show="step === 1" class="space-y-4">
                                    <h3 class="text-lg font-semibold text-ink">Step 1: Informasi Perusahaan</h3>

                                    <div>
                                        <label for="pj-company-name" class="block text-sm font-medium text-ink">
                                            Nama Perusahaan <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="pj-company-name"
                                            type="text"
                                            x-model.trim="form.company_name"
                                            placeholder="Contoh: PT Swarnatech Solutions Indonesia"
                                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                        >
                                        <p x-show="errors.company_name" x-text="errors.company_name" class="mt-1 text-xs text-danger"></p>
                                    </div>

                                    <div>
                                        <label for="pj-company-logo" class="block text-sm font-medium text-ink">
                                            Logo Perusahaan (Opsional)
                                        </label>
                                        <div class="mt-1.5 flex flex-col gap-3 sm:flex-row sm:items-center">
                                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-[8px] border border-border bg-surface">
                                                <template x-if="logoPreview">
                                                    <img :src="logoPreview" alt="Pratinjau logo perusahaan" class="h-full w-full object-cover">
                                                </template>
                                                <template x-if="!logoPreview">
                                                    <x-lucide-building-2 class="h-6 w-6 text-muted" aria-hidden="true" />
                                                </template>
                                            </div>
                                            <div class="flex-1 space-y-1.5">
                                                <input
                                                    id="pj-company-logo"
                                                    type="file"
                                                    accept="image/png,image/jpeg,image/webp"
                                                    @change="handleLogoChange($event)"
                                                    class="block w-full text-xs text-[#475569] file:mr-3 file:rounded-[6px] file:border file:border-border file:bg-surface file:px-3 file:py-2 file:text-xs file:font-medium file:text-ink hover:file:bg-white"
                                                >
                                                <div class="flex items-center gap-3 text-xs text-[#475569]">
                                                    <span>Format PNG, JPG, atau WebP (maks. 2 MB).</span>
                                                    <button
                                                        type="button"
                                                        x-show="logoPreview"
                                                        @click="clearLogo()"
                                                        class="font-medium text-danger hover:underline"
                                                    >
                                                        Hapus logo
                                                    </button>
                                                </div>
                                                <p x-show="errors.company_logo" x-text="errors.company_logo" class="text-xs text-danger"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="pj-company-email" class="block text-sm font-medium text-ink">
                                                Email Perusahaan <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="pj-company-email"
                                                type="email"
                                                x-model.trim="form.company_email"
                                                placeholder="hrd@perusahaan.co.id"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                            <p x-show="errors.company_email" x-text="errors.company_email" class="mt-1 text-xs text-danger"></p>
                                        </div>

                                        <div>
                                            <label for="pj-company-phone" class="block text-sm font-medium text-ink">
                                                Nomor Telepon <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="pj-company-phone"
                                                type="tel"
                                                x-model.trim="form.company_phone"
                                                placeholder="0812xxxxxxxx"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                            <p x-show="errors.company_phone" x-text="errors.company_phone" class="mt-1 text-xs text-danger"></p>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="pj-company-website" class="block text-sm font-medium text-ink">
                                            Website Perusahaan (Opsional)
                                        </label>
                                        <input
                                            id="pj-company-website"
                                            type="url"
                                            x-model.trim="form.company_website"
                                            placeholder="https://perusahaan.co.id"
                                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                        >
                                    </div>

                                    <div>
                                        <label for="pj-company-address" class="block text-sm font-medium text-ink">
                                            Alamat Perusahaan <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            id="pj-company-address"
                                            rows="2"
                                            x-model.trim="form.company_address"
                                            placeholder="Jalan, nomor gedung, kelurahan, dan kota"
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                        <p x-show="errors.company_address" x-text="errors.company_address" class="mt-1 text-xs text-danger"></p>
                                    </div>
                                </div>

                                {{-- Step 2: Informasi Pekerjaan --}}
                                <div x-show="step === 2" x-cloak class="space-y-4">
                                    <h3 class="text-lg font-semibold text-ink">Step 2: Informasi Pekerjaan</h3>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="pj-job-title" class="block text-sm font-medium text-ink">
                                                Nama Posisi <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                id="pj-job-title"
                                                type="text"
                                                x-model.trim="form.job_title"
                                                placeholder="Contoh: Admin Operasional"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                            <p x-show="errors.job_title" x-text="errors.job_title" class="mt-1 text-xs text-danger"></p>
                                        </div>

                                        <div>
                                            <label for="pj-job-category" class="block text-sm font-medium text-ink">
                                                Kategori Pekerjaan <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="pj-job-category"
                                                x-model="form.category"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                                <option value="">Pilih kategori</option>
                                                @foreach ($categories as $categoryName)
                                                    <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                                                @endforeach
                                            </select>
                                            <p x-show="errors.category" x-text="errors.category" class="mt-1 text-xs text-danger"></p>
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div>
                                            <label for="pj-job-type" class="block text-sm font-medium text-ink">
                                                Jenis Pekerjaan <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="pj-job-type"
                                                x-model="form.job_type"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                                <option value="Full Time">Full Time</option>
                                                <option value="Part Time">Part Time</option>
                                                <option value="Magang">Magang</option>
                                                <option value="Kontrak">Kontrak</option>
                                                <option value="Freelance">Freelance</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="pj-work-system" class="block text-sm font-medium text-ink">
                                                Sistem Kerja <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="pj-work-system"
                                                x-model="form.work_system"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                                <option value="Kerja di Lokasi (On-site)">Kerja di Lokasi (On-site)</option>
                                                <option value="Hybrid">Hybrid</option>
                                                <option value="Kerja Jarak Jauh (Remote)">Kerja Jarak Jauh (Remote)</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="pj-vacancies" class="block text-sm font-medium text-ink">
                                                Jumlah Kebutuhan
                                            </label>
                                            <input
                                                id="pj-vacancies"
                                                type="number"
                                                min="1"
                                                x-model="form.vacancies"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="pj-city" class="block text-sm font-medium text-ink">
                                                Kabupaten / Kota <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="pj-city"
                                                x-model="form.city"
                                                @change="form.district = ''"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                                <option value="">Pilih kabupaten/kota</option>
                                                <template x-for="cityName in Object.keys(districtsByCity)" :key="cityName">
                                                    <option :value="cityName" x-text="cityName"></option>
                                                </template>
                                            </select>
                                            <p x-show="errors.city" x-text="errors.city" class="mt-1 text-xs text-danger"></p>
                                        </div>

                                        <div>
                                            <label for="pj-district" class="block text-sm font-medium text-ink">
                                                Kecamatan <span class="text-danger">*</span>
                                            </label>
                                            <select
                                                id="pj-district"
                                                x-model="form.district"
                                                :disabled="!form.city"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink disabled:opacity-60"
                                            >
                                                <option value="">Pilih kecamatan</option>
                                                <template x-for="distName in availableDistricts" :key="distName">
                                                    <option :value="distName" x-text="distName"></option>
                                                </template>
                                            </select>
                                            <p x-show="errors.district" x-text="errors.district" class="mt-1 text-xs text-danger"></p>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="pj-work-address" class="block text-sm font-medium text-ink">
                                            Alamat Lokasi Kerja <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            id="pj-work-address"
                                            rows="2"
                                            x-model.trim="form.work_address"
                                            placeholder="Detail alamat lokasi penempatan kerja"
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                        <p x-show="errors.work_address" x-text="errors.work_address" class="mt-1 text-xs text-danger"></p>
                                    </div>
                                </div>

                                {{-- Step 3: Deskripsi Pekerjaan --}}
                                <div x-show="step === 3" x-cloak class="space-y-4">
                                    <h3 class="text-lg font-semibold text-ink">Step 3: Deskripsi Pekerjaan</h3>

                                    <div>
                                        <label for="pj-description" class="block text-sm font-medium text-ink">
                                            Deskripsi Pekerjaan <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            id="pj-description"
                                            rows="3"
                                            x-model.trim="form.description"
                                            placeholder="Ringkasan peran dan lingkup pekerjaan"
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                        <p x-show="errors.description" x-text="errors.description" class="mt-1 text-xs text-danger"></p>
                                    </div>

                                    <div>
                                        <label for="pj-responsibilities" class="block text-sm font-medium text-ink">
                                            Tanggung Jawab
                                        </label>
                                        <textarea
                                            id="pj-responsibilities"
                                            rows="3"
                                            x-model.trim="form.responsibilities"
                                            placeholder="Poin-poin tugas utama sehari-hari"
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                    </div>

                                    <div>
                                        <label for="pj-requirements" class="block text-sm font-medium text-ink">
                                            Persyaratan <span class="text-danger">*</span>
                                        </label>
                                        <textarea
                                            id="pj-requirements"
                                            rows="3"
                                            x-model.trim="form.requirements"
                                            placeholder="Tulis satu syarat per baris&#10;Contoh: Minimal pendidikan S1&#10;Pengalaman kerja 2 tahun"
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                        <p class="mt-1 text-xs text-muted">Tulis satu syarat per baris agar mudah dibaca.</p>
                                        <p x-show="errors.requirements" x-text="errors.requirements" class="mt-1 text-xs text-danger"></p>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="pj-education" class="block text-sm font-medium text-ink">
                                                Pendidikan Minimum
                                            </label>
                                            <select
                                                id="pj-education"
                                                x-model="form.education"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                                <option value="SMA / SMK">SMA / SMK</option>
                                                <option value="D3">D3</option>
                                                <option value="S1">S1</option>
                                                <option value="SMP">SMP</option>
                                                <option value="Semua Jenjang">Semua Jenjang</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="pj-working-hours" class="block text-sm font-medium text-ink">
                                                Jam Kerja
                                            </label>
                                            <input
                                                id="pj-working-hours"
                                                type="text"
                                                x-model.trim="form.working_hours"
                                                placeholder="Contoh: Senin s/d Sabtu, 08.00 - 17.00"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-3">
                                        <div>
                                            <label for="pj-salary-min" class="block text-sm font-medium text-ink">
                                                Gaji Minimum (Rp)
                                            </label>
                                            <input
                                                id="pj-salary-min"
                                                type="number"
                                                min="0"
                                                step="100000"
                                                x-model="form.salary_min"
                                                placeholder="3000000"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                        </div>

                                        <div>
                                            <label for="pj-salary-max" class="block text-sm font-medium text-ink">
                                                Gaji Maksimum (Rp)
                                            </label>
                                            <input
                                                id="pj-salary-max"
                                                type="number"
                                                min="0"
                                                step="100000"
                                                x-model="form.salary_max"
                                                placeholder="4500000"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                            >
                                        </div>

                                        <div>
                                            <label for="pj-expires-at" class="block text-sm font-medium text-ink">
                                                Batas Akhir Lamaran
                                            </label>
                                            <input
                                                id="pj-expires-at"
                                                type="date"
                                                x-model="form.expires_at"
                                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                                            >
                                        </div>
                                    </div>
                                </div>

                                {{-- Step 4: Informasi Lamaran --}}
                                <div x-show="step === 4" x-cloak class="space-y-4">
                                    <h3 class="text-lg font-semibold text-ink">Step 4: Informasi Lamaran</h3>

                                    <div>
                                        <span class="block text-sm font-medium text-ink">Metode Melamar <span class="text-danger">*</span></span>
                                        <div class="mt-2 grid gap-3 sm:grid-cols-3">
                                            <label class="flex cursor-pointer items-center gap-2.5 rounded-[8px] border p-3 text-sm transition-colors"
                                                :class="form.apply_method === 'whatsapp' ? 'border-primary bg-[#EFF6FF] font-medium text-primary' : 'border-border bg-white text-ink'">
                                                <input type="radio" name="apply_method" value="whatsapp" x-model="form.apply_method" class="h-4 w-4">
                                                <span>WhatsApp</span>
                                            </label>
                                            <label class="flex cursor-pointer items-center gap-2.5 rounded-[8px] border p-3 text-sm transition-colors"
                                                :class="form.apply_method === 'email' ? 'border-primary bg-[#EFF6FF] font-medium text-primary' : 'border-border bg-white text-ink'">
                                                <input type="radio" name="apply_method" value="email" x-model="form.apply_method" class="h-4 w-4">
                                                <span>Email</span>
                                            </label>
                                            <label class="flex cursor-pointer items-center gap-2.5 rounded-[8px] border p-3 text-sm transition-colors"
                                                :class="form.apply_method === 'external_url' ? 'border-primary bg-[#EFF6FF] font-medium text-primary' : 'border-border bg-white text-ink'">
                                                <input type="radio" name="apply_method" value="external_url" x-model="form.apply_method" class="h-4 w-4">
                                                <span>Tautan Website</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div x-show="form.apply_method === 'whatsapp' || form.apply_method === 'email'">
                                        <label for="pj-apply-contact" class="block text-sm font-medium text-ink">
                                            <span x-text="form.apply_method === 'whatsapp' ? 'Nomor WhatsApp Tujuan' : 'Email Tujuan Lamaran'"></span>
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="pj-apply-contact"
                                            :type="form.apply_method === 'email' ? 'email' : 'tel'"
                                            x-model.trim="form.apply_contact"
                                            :placeholder="form.apply_method === 'whatsapp' ? 'Contoh: 0812xxxxxxxx' : 'Contoh: rekrutmen@perusahaan.co.id'"
                                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                        >
                                        <p x-show="errors.apply_contact" x-text="errors.apply_contact" class="mt-1 text-xs text-danger"></p>
                                    </div>

                                    <div x-show="form.apply_method === 'external_url'">
                                        <label for="pj-apply-url" class="block text-sm font-medium text-ink">
                                            URL Lamaran <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            id="pj-apply-url"
                                            type="url"
                                            x-model.trim="form.apply_url"
                                            placeholder="https://karier.perusahaan.co.id/lowongan"
                                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                                        >
                                        <p x-show="errors.apply_url" x-text="errors.apply_url" class="mt-1 text-xs text-danger"></p>
                                    </div>

                                    <div>
                                        <label for="pj-apply-instructions" class="block text-sm font-medium text-ink">
                                            Instruksi Tambahan (Opsional)
                                        </label>
                                        <textarea
                                            id="pj-apply-instructions"
                                            rows="3"
                                            x-model.trim="form.apply_instructions"
                                            placeholder="Contoh: Cantumkan subjek email Posisi_Nama Lengkap atau bawa berkas lamaran lengkap."
                                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                                        ></textarea>
                                    </div>
                                </div>

                                {{-- Step 5: Review --}}
                                <div x-show="step === 5" x-cloak class="space-y-5">
                                    <h3 class="text-lg font-semibold text-ink">Step 5: Review Informasi Lowongan</h3>

                                    <div class="rounded-[10px] border border-border bg-surface p-4 space-y-3">
                                        <div class="flex items-center justify-between border-b border-border pb-2">
                                            <h4 class="text-sm font-semibold text-ink">Informasi Perusahaan</h4>
                                            <button type="button" @click="goToStep(1)" class="text-xs font-medium text-primary hover:underline">Ubah</button>
                                        </div>
                                        <div class="flex items-start gap-3">
                                            <template x-if="logoPreview">
                                                <img :src="logoPreview" alt="Logo perusahaan" class="h-12 w-12 rounded-[8px] border border-border object-cover">
                                            </template>
                                            <dl class="grid flex-1 gap-2 text-xs sm:grid-cols-2">
                                                <div><dt class="text-[#475569]">Nama Perusahaan</dt><dd class="font-medium text-ink" x-text="form.company_name || '-'"></dd></div>
                                                <div><dt class="text-[#475569]">Email</dt><dd class="font-medium text-ink" x-text="form.company_email || '-'"></dd></div>
                                                <div><dt class="text-[#475569]">Telepon</dt><dd class="font-medium text-ink" x-text="form.company_phone || '-'"></dd></div>
                                                <div><dt class="text-[#475569]">Website</dt><dd class="font-medium text-ink" x-text="form.company_website || '-'"></dd></div>
                                                <div class="sm:col-span-2"><dt class="text-[#475569]">Alamat</dt><dd class="font-medium text-ink" x-text="form.company_address || '-'"></dd></div>
                                            </dl>
                                        </div>
                                    </div>

                                    <div class="rounded-[10px] border border-border bg-surface p-4 space-y-3">
                                        <div class="flex items-center justify-between border-b border-border pb-2">
                                            <h4 class="text-sm font-semibold text-ink">Informasi Pekerjaan</h4>
                                            <button type="button" @click="goToStep(2)" class="text-xs font-medium text-primary hover:underline">Ubah</button>
                                        </div>
                                        <dl class="grid gap-2 text-xs sm:grid-cols-2">
                                            <div><dt class="text-[#475569]">Posisi</dt><dd class="font-medium text-ink" x-text="form.job_title || '-'"></dd></div>
                                            <div><dt class="text-[#475569]">Kategori</dt><dd class="font-medium text-ink" x-text="form.category || '-'"></dd></div>
                                            <div><dt class="text-[#475569]">Jenis &amp; Sistem Kerja</dt><dd class="font-medium text-ink" x-text="`${form.job_type} (${form.work_system})`"></dd></div>
                                            <div><dt class="text-[#475569]">Jumlah Kebutuhan</dt><dd class="font-medium text-ink" x-text="`${form.vacancies || 1} orang`"></dd></div>
                                            <div class="sm:col-span-2"><dt class="text-[#475569]">Lokasi Kerja</dt><dd class="font-medium text-ink" x-text="`${form.district || '-'}, ${form.city || '-'} (${form.work_address || '-'})`"></dd></div>
                                        </dl>
                                    </div>

                                    <div class="rounded-[10px] border border-border bg-surface p-4 space-y-3">
                                        <div class="flex items-center justify-between border-b border-border pb-2">
                                            <h4 class="text-sm font-semibold text-ink">Deskripsi &amp; Ketentuan</h4>
                                            <button type="button" @click="goToStep(3)" class="text-xs font-medium text-primary hover:underline">Ubah</button>
                                        </div>
                                        <dl class="grid gap-2 text-xs sm:grid-cols-2">
                                            <div><dt class="text-[#475569]">Pendidikan Minimal</dt><dd class="font-medium text-ink" x-text="form.education"></dd></div>
                                            <div><dt class="text-[#475569]">Jam Kerja</dt><dd class="font-medium text-ink" x-text="form.working_hours || 'Tidak dicantumkan'"></dd></div>
                                            <div><dt class="text-[#475569]">Rentang Gaji</dt><dd class="font-medium text-ink" x-text="formattedSalary()"></dd></div>
                                            <div><dt class="text-[#475569]">Batas Akhir Lamaran</dt><dd class="font-medium text-ink" x-text="form.expires_at || 'Tidak ditentukan'"></dd></div>
                                            <div class="sm:col-span-2"><dt class="text-[#475569]">Deskripsi</dt><dd class="whitespace-pre-line font-medium text-ink" x-text="form.description || '-'"></dd></div>
                                            <div class="sm:col-span-2" x-show="form.responsibilities"><dt class="text-[#475569]">Tanggung Jawab</dt><dd class="whitespace-pre-line font-medium text-ink" x-text="form.responsibilities"></dd></div>
                                            <div class="sm:col-span-2"><dt class="text-[#475569]">Persyaratan</dt><dd class="whitespace-pre-line font-medium text-ink" x-text="form.requirements || '-'"></dd></div>
                                        </dl>
                                    </div>

                                    <div class="rounded-[10px] border border-border bg-surface p-4 space-y-3">
                                        <div class="flex items-center justify-between border-b border-border pb-2">
                                            <h4 class="text-sm font-semibold text-ink">Informasi Lamaran</h4>
                                            <button type="button" @click="goToStep(4)" class="text-xs font-medium text-primary hover:underline">Ubah</button>
                                        </div>
                                        <dl class="grid gap-2 text-xs sm:grid-cols-2">
                                            <div><dt class="text-[#475569]">Metode Melamar</dt><dd class="font-medium text-ink" x-text="applyMethodLabel()"></dd></div>
                                            <div>
                                                <dt class="text-[#475569]" x-text="form.apply_method === 'external_url' ? 'URL Lamaran' : 'Kontak Tujuan'"></dt>
                                                <dd class="font-medium text-ink" x-text="form.apply_method === 'external_url' ? (form.apply_url || '-') : (form.apply_contact || '-')"></dd>
                                            </div>
                                            <div class="sm:col-span-2" x-show="form.apply_instructions"><dt class="text-[#475569]">Instruksi Tambahan</dt><dd class="whitespace-pre-line font-medium text-ink" x-text="form.apply_instructions"></dd></div>
                                        </dl>
                                    </div>
                                </div>

                                {{-- Navigation Actions --}}
                                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-border pt-5 sm:flex-row sm:items-center sm:justify-between">
                                    <button
                                        type="button"
                                        x-show="step > 1"
                                        @click="prevStep()"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
                                    >
                                        Sebelumnya
                                    </button>
                                    <div x-show="step === 1" class="hidden sm:block"></div>

                                    <button
                                        type="button"
                                        x-show="step < 5"
                                        @click="nextStep()"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                                    >
                                        Lanjutkan
                                    </button>

                                    <button
                                        type="submit"
                                        x-show="step === 5"
                                        x-cloak
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                                    >
                                        Kirim Pengajuan Lowongan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ Perusahaan --}}
        <section id="faq-perusahaan" class="scroll-mt-20 border-t border-border bg-white py-12 md:py-16">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6">
                <div class="mx-auto max-w-3xl">
                    <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[28px]">
                        FAQ untuk Perusahaan
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#475569] md:text-base">
                        Pertanyaan yang sering diajukan oleh HRD dan pemilik usaha sebelum memasang lowongan di KerjaJambi.
                    </p>

                    @php
                        $employerFaqs = [
                            [
                                'q' => 'Apakah memasang lowongan reguler di KerjaJambi gratis?',
                                'a' => 'Ya. Pilihan Regular Listing tersedia gratis untuk publikasi lowongan di website KerjaJambi lengkap dengan halaman detail, logo perusahaan, dan tombol lamaran langsung ke kontak resmi.',
                            ],
                            [
                                'q' => 'Apakah perusahaan wajib mendaftar akun terlebih dahulu?',
                                'a' => 'Tidak wajib. Anda bisa langsung mengisi formulir pasang loker tanpa membuat akun. Namun jika perusahaan Anda sering membuka lowongan, tersedia akun perusahaan opsional agar profil usaha otomatis terisi dan lowongan lebih mudah dikelola.',
                            ],
                            [
                                'q' => 'Mengapa lowongan tidak langsung tayang setelah dikirim?',
                                'a' => 'Setiap pengajuan lowongan melewati proses pemeriksaan oleh tim KerjaJambi untuk memastikan kejelasan identitas usaha, lokasi di Provinsi Jambi, dan kontak resmi, demi menjaga kepercayaan pencari kerja.',
                            ],
                            [
                                'q' => 'Bagaimana pelamar menghubungi perusahaan kami?',
                                'a' => 'Pelamar akan diarahkan langsung ke nomor WhatsApp, alamat email, atau tautan halaman rekrutmen resmi yang Anda cantumkan pada tahap Informasi Lamaran.',
                            ],
                            [
                                'q' => 'Apakah lowongan bisa ditutup lebih awal jika kandidat sudah didapat?',
                                'a' => 'Bisa. Jika menggunakan akun perusahaan, Anda dapat menutup lowongan langsung dari Dashboard Perusahaan. Jika mengirim tanpa akun, silakan hubungi tim KerjaJambi melalui halaman Kontak Resmi dengan menyertakan kode tracking.',
                            ],
                            [
                                'q' => 'Apa syarat agar pengajuan lowongan cepat disetujui?',
                                'a' => 'Cantumkan nama perusahaan yang jelas, lokasi kerja lengkap di Jambi, deskripsi serta persyaratan yang masuk akal, kontak resmi perusahaan, dan pastikan tidak ada pungutan biaya apa pun kepada pelamar.',
                            ],
                        ];
                    @endphp

                    <div class="mt-6 space-y-3">
                        @foreach ($employerFaqs as $faqIndex => $faqItem)
                            <details
                                class="group rounded-[12px] border border-border bg-surface p-5 transition-colors duration-150 open:border-primary/40"
                                @if ($faqIndex === 0) open @endif
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-ink md:text-base">
                                    <span>{{ $faqItem['q'] }}</span>
                                    <x-lucide-chevron-down class="h-5 w-5 shrink-0 text-muted transition-transform duration-150 group-open:rotate-180" aria-hidden="true" />
                                </summary>
                                <p class="mt-3 border-t border-border pt-3 text-sm leading-relaxed text-[#475569]">
                                    {{ $faqItem['a'] }}
                                </p>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- F. Final CTA --}}
        <section class="border-t border-border bg-surface/60 py-12 md:py-16">
            <div class="mx-auto max-w-[1200px] px-4 text-center sm:px-6">
                <h2 class="text-2xl font-bold tracking-tight text-ink md:text-[32px]">
                    Siap Menemukan Kandidat Anda?
                </h2>
                <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-[#475569] md:text-base">
                    Mulai publikasikan kebutuhan rekrutmen perusahaan Anda melalui KerjaJambi.
                </p>
                <div class="mt-6">
                    <a
                        href="#form-publikasi"
                        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover sm:w-auto"
                    >
                        <span>Pasang Lowongan Sekarang</span>
                        <x-lucide-arrow-up class="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('postJobWizard', (districtsByCity) => ({
                step: 1,
                maxReachedStep: 1,
                submitted: false,
                districtsByCity: districtsByCity || {},
                stepLabels: [
                    'Perusahaan',
                    'Pekerjaan',
                    'Deskripsi',
                    'Lamaran',
                    'Review',
                ],
                logoPreview: null,
                errors: {},
                form: {
                    company_name: '',
                    company_email: '',
                    company_phone: '',
                    company_website: '',
                    company_address: '',
                    job_title: '',
                    category: '',
                    job_type: 'Full Time',
                    work_system: 'Kerja di Lokasi (On-site)',
                    vacancies: 1,
                    city: '',
                    district: '',
                    work_address: '',
                    description: '',
                    responsibilities: '',
                    requirements: '',
                    education: 'SMA / SMK',
                    working_hours: '',
                    salary_min: '',
                    salary_max: '',
                    expires_at: '',
                    apply_method: 'whatsapp',
                    apply_contact: '',
                    apply_url: '',
                    apply_instructions: '',
                },

                get availableDistricts() {
                    return this.form.city && this.districtsByCity[this.form.city]
                        ? this.districtsByCity[this.form.city]
                        : [];
                },

                handleLogoChange(event) {
                    this.errors.company_logo = '';
                    const file = event.target.files?.[0];
                    if (!file) {
                        return;
                    }
                    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
                        this.errors.company_logo = 'Format file harus PNG, JPG, atau WebP.';
                        event.target.value = '';
                        return;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        this.errors.company_logo = 'Ukuran logo maksimal 2 MB.';
                        event.target.value = '';
                        return;
                    }
                    if (this.logoPreview) {
                        URL.revokeObjectURL(this.logoPreview);
                    }
                    this.logoPreview = URL.createObjectURL(file);
                },

                clearLogo() {
                    if (this.logoPreview) {
                        URL.revokeObjectURL(this.logoPreview);
                    }
                    this.logoPreview = null;
                    const input = document.getElementById('pj-company-logo');
                    if (input) {
                        input.value = '';
                    }
                },

                validateStep(targetStep) {
                    const errs = {};

                    if (targetStep === 1) {
                        if (!this.form.company_name) errs.company_name = 'Nama perusahaan wajib diisi.';
                        if (!this.form.company_email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.company_email)) {
                            errs.company_email = 'Masukkan alamat email perusahaan yang valid.';
                        }
                        if (!this.form.company_phone) errs.company_phone = 'Nomor telepon wajib diisi.';
                        if (!this.form.company_address) errs.company_address = 'Alamat perusahaan wajib diisi.';
                    }

                    if (targetStep === 2) {
                        if (!this.form.job_title) errs.job_title = 'Nama posisi wajib diisi.';
                        if (!this.form.category) errs.category = 'Kategori pekerjaan wajib dipilih.';
                        if (!this.form.city) errs.city = 'Kabupaten atau kota wajib dipilih.';
                        if (!this.form.district) errs.district = 'Kecamatan wajib dipilih.';
                        if (!this.form.work_address) errs.work_address = 'Alamat lokasi kerja wajib diisi.';
                    }

                    if (targetStep === 3) {
                        if (!this.form.description) errs.description = 'Deskripsi pekerjaan wajib diisi.';
                        if (!this.form.requirements) errs.requirements = 'Persyaratan wajib diisi.';
                    }

                    if (targetStep === 4) {
                        if (this.form.apply_method === 'whatsapp' && !this.form.apply_contact) {
                            errs.apply_contact = 'Nomor WhatsApp tujuan wajib diisi.';
                        } else if (this.form.apply_method === 'email' && (!this.form.apply_contact || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.apply_contact))) {
                            errs.apply_contact = 'Email tujuan lamaran wajib valid.';
                        } else if (this.form.apply_method === 'external_url' && !/^https?:\/\/.+/i.test(this.form.apply_url)) {
                            errs.apply_url = 'URL lamaran wajib diawali http:// atau https://.';
                        }
                    }

                    this.errors = errs;
                    return Object.keys(errs).length === 0;
                },

                nextStep() {
                    if (!this.validateStep(this.step)) {
                        return;
                    }
                    this.step = Math.min(5, this.step + 1);
                    this.maxReachedStep = Math.max(this.maxReachedStep, this.step);
                },

                prevStep() {
                    this.errors = {};
                    this.step = Math.max(1, this.step - 1);
                },

                goToStep(target) {
                    if (target <= this.maxReachedStep) {
                        this.errors = {};
                        this.step = target;
                    }
                },

                formattedSalary() {
                    const min = Number(this.form.salary_min);
                    const max = Number(this.form.salary_max);
                    const fmt = (n) => 'Rp' + n.toLocaleString('id-ID');
                    if (min > 0 && max > 0) return `${fmt(min)} sampai ${fmt(max)}`;
                    if (min > 0) return `Mulai ${fmt(min)}`;
                    if (max > 0) return `Hingga ${fmt(max)}`;
                    return 'Tidak dicantumkan';
                },

                applyMethodLabel() {
                    if (this.form.apply_method === 'whatsapp') return 'WhatsApp';
                    if (this.form.apply_method === 'email') return 'Email';
                    return 'Tautan Website';
                },

                submitMock() {
                    this.submitted = true;
                },

                resetForm() {
                    this.clearLogo();
                    this.step = 1;
                    this.maxReachedStep = 1;
                    this.submitted = false;
                    this.errors = {};
                    this.form = {
                        company_name: '',
                        company_email: '',
                        company_phone: '',
                        company_website: '',
                        company_address: '',
                        job_title: '',
                        category: '',
                        job_type: 'Full Time',
                        work_system: 'Kerja di Lokasi (On-site)',
                        vacancies: 1,
                        city: '',
                        district: '',
                        work_address: '',
                        description: '',
                        responsibilities: '',
                        requirements: '',
                        education: 'SMA / SMK',
                        working_hours: '',
                        salary_min: '',
                        salary_max: '',
                        expires_at: '',
                        apply_method: 'whatsapp',
                        apply_contact: '',
                        apply_url: '',
                        apply_instructions: '',
                    };
                },
            }));
        });
    </script>
</x-layouts.app>
