<form wire:submit="submit" class="grid gap-6 lg:grid-cols-12 lg:items-start">
    <div class="lg:col-span-6 rounded-[12px] border border-border bg-white p-5 sm:p-6 space-y-5">
        <div class="hidden" aria-hidden="true">
            <label for="cv_website_hp">Website</label>
            <input id="cv_website_hp" type="text" wire:model="website_hp" tabindex="-1" autocomplete="off">
        </div>

        <div wire:key="cv-target-job-combobox">
            <label for="cv_job_id" class="block text-sm font-medium text-ink">
                Sesuaikan dengan Lowongan Kerja (Opsional)
            </label>
            <p class="mt-0.5 text-xs text-muted">
                Pilih posisi di KerjaJambi jika ingin CV difokuskan ke lowongan tertentu.
            </p>
            <x-searchable-select
                id="cv_job_id"
                model="job_id"
                :options="$jobOptions"
                :live="true"
                empty-label="Umum (Format CV ATS Standar)"
                placeholder="Ketik nama posisi atau perusahaan sasaran..."
            />
        </div>

        <div>
            <p class="block text-sm font-medium text-ink">Sumber Data CV</p>
            <div class="mt-2 grid grid-cols-2 gap-3" role="tablist" aria-label="Pilih cara input CV">
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $input_mode === 'upload' ? 'true' : 'false' }}"
                    wire:click="setInputMode('upload')"
                    class="flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border px-3 text-sm font-medium transition-colors duration-150 {{ $input_mode === 'upload' ? 'border-primary bg-[#EFF6FF] text-primary' : 'border-border bg-white text-ink hover:bg-surface' }}"
                >
                    <x-lucide-upload class="h-4 w-4 shrink-0" aria-hidden="true" />
                    <span>Unggah CV</span>
                </button>

                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $input_mode === 'manual' ? 'true' : 'false' }}"
                    wire:click="setInputMode('manual')"
                    class="flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border px-3 text-sm font-medium transition-colors duration-150 {{ $input_mode === 'manual' ? 'border-primary bg-[#EFF6FF] text-primary' : 'border-border bg-white text-ink hover:bg-surface' }}"
                >
                    <x-lucide-file-pen-line class="h-4 w-4 shrink-0" aria-hidden="true" />
                    <span>Isi Manual</span>
                </button>
            </div>
        </div>

        @if ($input_mode === 'upload')
            <div class="rounded-[10px] border border-border bg-surface p-4">
                <label for="cv_file" class="block text-sm font-medium text-ink">
                    Berkas CV (PDF atau DOCX, maks 2 MB) <span aria-hidden="true" class="text-danger">*</span>
                </label>
                <input
                    id="cv_file"
                    type="file"
                    wire:model="cv_file"
                    accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    @error('cv_file') aria-invalid="true" aria-describedby="cv_file_err" @enderror
                    class="mt-2 block w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-ink"
                >
                <div wire:loading wire:target="cv_file" class="mt-2 text-xs font-medium text-primary">
                    Membaca berkas untuk pratinjau...
                </div>
                @error('cv_file')
                    <p id="cv_file_err" class="mt-1.5 text-[13px] text-danger">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-muted">
                    Isi teks berkas akan langsung dipratinjau di sisi kanan dengan watermark. File disimpan privat dan dihapus otomatis setelah 24 jam.
                </p>
            </div>
        @else
            <div class="space-y-4 rounded-[10px] border border-border bg-surface p-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="manual_headline" class="block text-sm font-medium text-ink">
                            Posisi / Bidang Utama <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="manual_headline"
                            type="text"
                            wire:model.live.debounce.300ms="manual_headline"
                            placeholder="Contoh: Staf Administrasi"
                            @error('manual_headline') aria-invalid="true" aria-describedby="manual_headline_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('manual_headline')
                            <p id="manual_headline_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="manual_location" class="block text-sm font-medium text-ink">
                            Domisili (Opsional)
                        </label>
                        <input
                            id="manual_location"
                            type="text"
                            wire:model.live.debounce.300ms="manual_location"
                            placeholder="Contoh: Telanaipura, Kota Jambi"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>
                </div>

                <div>
                    <label for="manual_summary" class="block text-sm font-medium text-ink">
                        Ringkasan Diri (Opsional)
                    </label>
                    <textarea
                        id="manual_summary"
                        wire:model.live.debounce.300ms="manual_summary"
                        rows="2"
                        placeholder="Ringkas pengalaman dan keunggulan utamamu dalam 1 sampai 2 kalimat."
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                </div>

                <div>
                    <label for="manual_skills" class="block text-sm font-medium text-ink">
                        Keahlian (Pisahkan dengan koma) <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <input
                        id="manual_skills"
                        type="text"
                        wire:model.live.debounce.300ms="manual_skills"
                        placeholder="Microsoft Excel, Pencatatan Kas, Sistem POS"
                        @error('manual_skills') aria-invalid="true" aria-describedby="manual_skills_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('manual_skills')
                        <p id="manual_skills_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="manual_experience" class="block text-sm font-medium text-ink">
                        Pengalaman Kerja / Magang (Opsional)
                    </label>
                    <textarea
                        id="manual_experience"
                        wire:model.live.debounce.300ms="manual_experience"
                        rows="3"
                        placeholder="Kasir di Toko Maju Jambi (2023 - 2025)&#10;Magang Admin Gudang di CV Harapan (2022)"
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                </div>

                <div>
                    <label for="manual_education" class="block text-sm font-medium text-ink">
                        Pendidikan Terakhir <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <textarea
                        id="manual_education"
                        wire:model.live.debounce.300ms="manual_education"
                        rows="2"
                        placeholder="S1 Manajemen, Universitas Jambi (2019 - 2023)"
                        @error('manual_education') aria-invalid="true" aria-describedby="manual_education_err" @enderror
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                    @error('manual_education')
                        <p id="manual_education_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="manual_certifications" class="block text-sm font-medium text-ink">
                        Sertifikasi / Pelatihan (Opsional)
                    </label>
                    <textarea
                        id="manual_certifications"
                        wire:model.live.debounce.300ms="manual_certifications"
                        rows="2"
                        placeholder="Pelatihan Komputer Perkantoran BNSP (2023)"
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                </div>
            </div>
        @endif

        <div class="border-t border-border pt-5 space-y-4">
            <h2 class="text-base font-semibold text-ink">Data Penerima PDF Bersih</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="customer_name" class="block text-sm font-medium text-ink">
                        Nama Lengkap <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <input
                        id="customer_name"
                        type="text"
                        wire:model.live.debounce.300ms="customer_name"
                        autocomplete="name"
                        required
                        @error('customer_name') aria-invalid="true" aria-describedby="customer_name_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('customer_name')
                        <p id="customer_name_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer_email" class="block text-sm font-medium text-ink">
                        Email <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <input
                        id="customer_email"
                        type="email"
                        wire:model.live.debounce.300ms="customer_email"
                        autocomplete="email"
                        required
                        @error('customer_email') aria-invalid="true" aria-describedby="customer_email_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('customer_email')
                        <p id="customer_email_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="customer_phone" class="block text-sm font-medium text-ink">
                        Nomor WhatsApp <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <input
                        id="customer_phone"
                        type="tel"
                        wire:model.live.debounce.300ms="customer_phone"
                        autocomplete="tel"
                        placeholder="0812xxxxxxxx"
                        required
                        @error('customer_phone') aria-invalid="true" aria-describedby="customer_phone_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('customer_phone')
                        <p id="customer_phone_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="rounded-[10px] border border-border bg-surface p-4 space-y-2">
            <label class="flex items-start gap-3 text-sm text-ink cursor-pointer">
                <input
                    type="checkbox"
                    wire:model="privacy_accepted"
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-[#CBD5E1] text-primary"
                >
                <span>
                    Saya menyetujui <a href="{{ route('pages.privacy') }}" target="_blank" class="font-medium text-primary underline">Kebijakan Privasi (UU PDP)</a>. Berkas CV disimpan privat dan dihapus otomatis setelah 24 jam.
                </span>
            </label>
            @error('privacy_accepted')
                <p class="text-[13px] text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="lg:col-span-6 lg:sticky lg:top-20 rounded-[12px] border border-border bg-surface p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-semibold text-ink">Pratinjau CV ATS (1 Kolom)</h2>
            <span class="inline-flex items-center gap-1.5 rounded-[6px] border border-[#FCD34D] bg-[#FFFBEB] px-2.5 py-1 text-xs font-medium text-[#92400E]">
                <x-lucide-lock class="h-3.5 w-3.5" aria-hidden="true" />
                <span>{{ $preview['is_sample'] ? 'Contoh Tampilan - Ber-Watermark' : 'Mode Pratinjau - Ber-Watermark' }}</span>
            </span>
        </div>

        @if ($input_mode === 'upload' && $cv_file && $uploaded_preview_text === '' && ! $errors->has('cv_file'))
            <div class="rounded-[8px] border border-primary/30 bg-[#EFF6FF] px-3 py-2 text-xs text-[#1E40AF]">
                Berkas terunggah valid. Pratinjau teks penuh dan penyempurnaan AI akan diproses ke PDF bersih setelah pembayaran.
            </div>
        @endif

        <div class="relative overflow-hidden rounded-[8px] border border-[#CBD5E1] bg-white p-5 sm:p-7 select-none">
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-10 flex flex-col items-center justify-around overflow-hidden opacity-[0.16] select-none"
            >
                @for ($i = 0; $i < 4; $i++)
                    <div class="-rotate-[24deg] whitespace-nowrap text-center">
                        <p class="text-lg font-bold tracking-[0.22em] text-[#0F172A] sm:text-xl">
                            PREVIEW KERJAJAMBI.ID
                        </p>
                        <p class="text-[11px] font-semibold tracking-[0.16em] text-[#475569]">
                            BAYAR UNTUK UNDUH BERSIH
                        </p>
                    </div>
                @endfor
            </div>

            <div class="relative z-0 space-y-4 text-ink">
                <div class="border-b-2 border-ink pb-3">
                    <p class="text-lg font-bold leading-tight text-ink sm:text-xl">
                        {{ $preview['full_name'] }}
                    </p>
                    @if ($preview['headline'] !== '')
                        <p class="mt-0.5 text-sm font-semibold text-[#1E293B]">
                            {{ $preview['headline'] }}
                        </p>
                    @endif
                    @php
                        $contactParts = array_filter([
                            $preview['phone'],
                            $preview['email'],
                            $preview['location'],
                        ]);
                    @endphp
                    @if ($contactParts !== [])
                        <p class="mt-1 text-xs text-[#475569]">
                            {{ implode(' | ', $contactParts) }}
                        </p>
                    @endif
                </div>

                @if ($preview['summary'] !== '')
                    <div>
                        <p class="border-b border-[#CBD5E1] pb-1 text-xs font-bold uppercase tracking-wider text-ink">
                            Ringkasan Profil
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#334155]">
                            {{ $preview['summary'] }}
                        </p>
                    </div>
                @endif

                @if ($preview['experiences'] !== [])
                    <div>
                        <p class="border-b border-[#CBD5E1] pb-1 text-xs font-bold uppercase tracking-wider text-ink">
                            Pengalaman Kerja
                        </p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs leading-relaxed text-[#334155]">
                            @foreach ($preview['experiences'] as $exp)
                                <li>{{ $exp }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($preview['education'] !== [])
                    <div>
                        <p class="border-b border-[#CBD5E1] pb-1 text-xs font-bold uppercase tracking-wider text-ink">
                            Pendidikan
                        </p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs leading-relaxed text-[#334155]">
                            @foreach ($preview['education'] as $edu)
                                <li>{{ $edu }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($preview['skills'] !== [])
                    <div>
                        <p class="border-b border-[#CBD5E1] pb-1 text-xs font-bold uppercase tracking-wider text-ink">
                            Keahlian
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#334155]">
                            {{ implode(', ', $preview['skills']) }}
                        </p>
                    </div>
                @endif

                @if ($preview['certifications'] !== [])
                    <div>
                        <p class="border-b border-[#CBD5E1] pb-1 text-xs font-bold uppercase tracking-wider text-ink">
                            Sertifikasi
                        </p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs leading-relaxed text-[#334155]">
                            @foreach ($preview['certifications'] as $cert)
                                <li>{{ $cert }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <div class="rounded-[10px] border border-border bg-white p-4 space-y-3">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-muted">Tarif Unduh PDF Bersih</p>
                    <p class="mt-0.5 text-2xl font-bold text-ink tabular-nums">
                        Rp{{ number_format($price, 0, ',', '.') }}
                    </p>
                </div>
                <p class="text-right text-xs text-muted">
                    Aktif 24 jam<br>Tanpa watermark
                </p>
            </div>
            <p class="text-xs leading-relaxed text-[#475569]">
                Bayar sekali untuk penyempurnaan struktur oleh AI dan unduh file PDF ATS bersih tanpa watermark.
            </p>
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover disabled:opacity-60"
            >
                <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                <span wire:loading.remove wire:target="submit">Bayar & Unduh PDF Tanpa Watermark</span>
                <span wire:loading wire:target="submit">Menyiapkan Pembayaran...</span>
            </button>
        </div>
    </div>
</form>
