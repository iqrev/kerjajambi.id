<div>
    @php
        $steps = [
            1 => 'Perusahaan',
            2 => 'Lowongan',
            3 => 'Lamaran',
            4 => 'Paket & Kontak',
            5 => 'Review & Submit',
        ];
    @endphp

    <nav aria-label="Tahapan pengisian lowongan" class="mb-6">
        <ol class="grid grid-cols-5 gap-2">
            @foreach ($steps as $number => $label)
                @php
                    $isCurrent = $step === $number;
                    $isDone = $step > $number;
                @endphp
                <li>
                    <button
                        type="button"
                        @if ($isDone) wire:click="goToStep({{ $number }})" @else disabled @endif
                        class="flex w-full flex-col items-start rounded-[8px] border p-2.5 text-left transition-colors duration-150 {{ $isCurrent ? 'border-primary bg-[#EFF6FF] text-primary' : ($isDone ? 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534] hover:border-primary' : 'border-border bg-surface text-muted') }}"
                    >
                        <span class="text-xs font-semibold tabular-nums">Langkah {{ $number }}</span>
                        <span class="mt-0.5 hidden text-xs font-medium sm:block">{{ $label }}</span>
                    </button>
                </li>
            @endforeach
        </ol>
    </nav>

    @error('rate_limit')
        <div class="mb-4">
            <x-error-state title="Batas Pengajuan Tercapai" :message="$message" />
        </div>
    @enderror

    <form wire:submit="submit" class="rounded-[12px] border border-border bg-white p-5 md:p-6">
        {{-- Honeypot anti-spam --}}
        <div class="hidden" aria-hidden="true">
            <label for="employer-hp-website">Situs Web</label>
            <input id="employer-hp-website" type="text" wire:model="website_hp" tabindex="-1" autocomplete="off">
        </div>

        {{-- Step 1: Perusahaan --}}
        @if ($step === 1)
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold text-ink">1. Informasi Perusahaan</h2>
                    <p class="mt-1 text-sm text-[#475569]">Lengkapi identitas usaha atau perusahaan yang membuka lowongan.</p>
                </div>

                <div>
                    <label for="company_name" class="block text-sm font-medium text-ink">
                        Nama Perusahaan / Usaha <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <input
                        id="company_name"
                        type="text"
                        wire:model="company_name"
                        required
                        @error('company_name') aria-invalid="true" aria-describedby="company_name_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('company_name')
                        <p id="company_name_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_logo" class="block text-sm font-medium text-ink">
                        Logo Perusahaan (Opsional, JPG/PNG/WebP maks 2 MB)
                    </label>
                    <input
                        id="company_logo"
                        type="file"
                        wire:model="logo"
                        accept="image/jpeg,image/png,image/webp"
                        @error('logo') aria-invalid="true" aria-describedby="company_logo_err" @enderror
                        class="mt-1.5 block w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-ink"
                    >
                    <div wire:loading wire:target="logo" class="mt-1.5 text-xs text-primary">Memeriksa berkas logo...</div>
                    @error('logo')
                        <p id="company_logo_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div wire:key="company-city-combobox">
                        <label for="company_city_slug" class="block text-sm font-medium text-ink">
                            Kabupaten / Kota Perusahaan
                        </label>
                        <x-searchable-select
                            id="company_city_slug"
                            model="company_city_slug"
                            :options="$cityOptionsList"
                            :live="true"
                            empty-label="Semua Kabupaten / Kota"
                            placeholder="Ketik atau pilih kabupaten / kota..."
                        />
                    </div>

                    <div wire:key="company-district-combobox-{{ $company_city_slug }}">
                        <label for="company_district_id" class="block text-sm font-medium text-ink">
                            Kecamatan Perusahaan <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <x-searchable-select
                            id="company_district_id"
                            model="company_district_id"
                            :options="$companyDistrictOptions"
                            :required="true"
                            :has-error="$errors->has('company_district_id')"
                            error-id="company_district_err"
                            placeholder="Ketik nama kecamatan..."
                        />
                        @error('company_district_id')
                            <p id="company_district_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="company_village" class="block text-sm font-medium text-ink">
                            Kelurahan / Desa (Opsional)
                        </label>
                        <input
                            id="company_village"
                            type="text"
                            wire:model="company_village"
                            placeholder="Contoh: Simpang IV Sipin, Mendalo Darat"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>

                    <div>
                        <label for="company_phone" class="block text-sm font-medium text-ink">
                            Nomor WhatsApp Kantor <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="company_phone"
                            type="tel"
                            wire:model="company_phone"
                            placeholder="0812xxxxxxxx"
                            required
                            @error('company_phone') aria-invalid="true" aria-describedby="company_phone_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('company_phone')
                            <p id="company_phone_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="company_email" class="block text-sm font-medium text-ink">
                            Email Perusahaan <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="company_email"
                            type="email"
                            wire:model="company_email"
                            required
                            @error('company_email') aria-invalid="true" aria-describedby="company_email_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('company_email')
                            <p id="company_email_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="company_instagram" class="block text-sm font-medium text-ink">
                            Instagram (Opsional)
                        </label>
                        <input
                            id="company_instagram"
                            type="text"
                            wire:model="company_instagram"
                            placeholder="@namausaha.jambi"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>
                </div>

                <div>
                    <label for="company_website" class="block text-sm font-medium text-ink">
                        Website Perusahaan (Opsional)
                    </label>
                    <input
                        id="company_website"
                        type="url"
                        wire:model="company_website"
                        placeholder="https://..."
                        @error('company_website') aria-invalid="true" aria-describedby="company_website_err" @enderror
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('company_website')
                        <p id="company_website_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_address" class="block text-sm font-medium text-ink">
                        Alamat Lengkap <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <textarea
                        id="company_address"
                        wire:model="company_address"
                        rows="2"
                        required
                        @error('company_address') aria-invalid="true" aria-describedby="company_address_err" @enderror
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                    @error('company_address')
                        <p id="company_address_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company_description" class="block text-sm font-medium text-ink">
                        Profil Singkat Perusahaan (Opsional)
                    </label>
                    <textarea
                        id="company_description"
                        wire:model="company_description"
                        rows="2"
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                </div>
            </div>
        @endif

        {{-- Step 2: Lowongan --}}
        @if ($step === 2)
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold text-ink">2. Detail Lowongan</h2>
                    <p class="mt-1 text-sm text-[#475569]">Jelaskan posisi, lokasi penempatan, syarat pelamar, dan kompensasi.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="job_title" class="block text-sm font-medium text-ink">
                            Nama Posisi <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="job_title"
                            type="text"
                            wire:model="title"
                            placeholder="Contoh: Admin Gudang, Barista, Kasir"
                            required
                            @error('title') aria-invalid="true" aria-describedby="job_title_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('title')
                            <p id="job_title_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="job_vacancies" class="block text-sm font-medium text-ink">
                            Jumlah Kebutuhan <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="job_vacancies"
                            type="number"
                            min="1"
                            max="100"
                            wire:model="vacancies"
                            required
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink tabular-nums"
                        >
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="job_category_id" class="block text-sm font-medium text-ink">
                            Kategori <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <select
                            id="job_category_id"
                            wire:model="category_id"
                            required
                            @error('category_id') aria-invalid="true" aria-describedby="job_category_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p id="job_category_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div wire:key="job-city-combobox">
                        <label for="job_city_slug" class="block text-sm font-medium text-ink">
                            Kabupaten / Kota Penempatan
                        </label>
                        <x-searchable-select
                            id="job_city_slug"
                            model="job_city_slug"
                            :options="$cityOptionsList"
                            :live="true"
                            empty-label="Semua Kabupaten / Kota"
                            placeholder="Ketik atau pilih kabupaten / kota..."
                        />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div wire:key="job-district-combobox-{{ $job_city_slug }}">
                        <label for="job_district_id" class="block text-sm font-medium text-ink">
                            Kecamatan Penempatan <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <x-searchable-select
                            id="job_district_id"
                            model="job_district_id"
                            :options="$jobDistrictOptions"
                            :required="true"
                            :has-error="$errors->has('job_district_id')"
                            error-id="job_district_err"
                            placeholder="Ketik nama kecamatan..."
                        />
                        @error('job_district_id')
                            <p id="job_district_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="job_village" class="block text-sm font-medium text-ink">
                            Kelurahan / Desa Penempatan (Opsional)
                        </label>
                        <input
                            id="job_village"
                            type="text"
                            wire:model="job_village"
                            placeholder="Contoh: Bungo Barat, Rengas Condong"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="job_address" class="block text-sm font-medium text-ink">
                            Alamat / Patokan Lokasi Kerja (Opsional)
                        </label>
                        <input
                            id="job_address"
                            type="text"
                            wire:model="job_address"
                            placeholder="Contoh: Jl. Sudirman No. 10, dekat Simpang Pulai"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>

                    <div>
                        <label for="map_url" class="block text-sm font-medium text-ink">
                            Tautan Google Maps (Opsional)
                        </label>
                        <input
                            id="map_url"
                            type="url"
                            wire:model="map_url"
                            placeholder="https://maps.google.com/..."
                            @error('map_url') aria-invalid="true" aria-describedby="map_url_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('map_url')
                            <p id="map_url_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="job_education" class="block text-sm font-medium text-ink">Pendidikan Minimal</label>
                        <select id="job_education" wire:model="education" class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            @foreach ($educationLevels as $edu)
                                <option value="{{ $edu->value }}">{{ $edu->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="job_type" class="block text-sm font-medium text-ink">Tipe Pekerjaan</label>
                        <select id="job_type" wire:model="job_type" class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            @foreach ($jobTypes as $type)
                                <option value="{{ $type->value }}">{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="work_system" class="block text-sm font-medium text-ink">Sistem Kerja</label>
                        <select id="work_system" wire:model="work_system" class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            @foreach ($workSystems as $system)
                                <option value="{{ $system->value }}">{{ $system->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="working_hours" class="block text-sm font-medium text-ink">Jam Kerja / Shift (Opsional)</label>
                        <input
                            id="working_hours"
                            type="text"
                            wire:model="working_hours"
                            placeholder="Senin sampai Sabtu, 08:00 sampai 17:00 WIB"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>

                    <div>
                        <label for="expires_at" class="block text-sm font-medium text-ink">
                            Batas Lamaran <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="expires_at"
                            type="date"
                            wire:model="expires_at"
                            required
                            @error('expires_at') aria-invalid="true" aria-describedby="expires_at_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('expires_at')
                            <p id="expires_at_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="salary_disclosed" class="flex min-h-[44px] cursor-pointer items-center gap-2.5 text-sm font-medium text-ink">
                        <input id="salary_disclosed" type="checkbox" wire:model.live="salary_disclosed" class="h-4 w-4 rounded border-[#CBD5E1] text-primary">
                        <span>Tampilkan rentang gaji ke pelamar</span>
                    </label>

                    @if ($salary_disclosed)
                        <div class="mt-2 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="salary_min" class="block text-sm font-medium text-ink">Gaji Minimum (Rp)</label>
                                <input id="salary_min" type="number" wire:model="salary_min" placeholder="2500000" class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink tabular-nums">
                            </div>
                            <div>
                                <label for="salary_max" class="block text-sm font-medium text-ink">Gaji Maksimum (Rp)</label>
                                <input
                                    id="salary_max"
                                    type="number"
                                    wire:model="salary_max"
                                    placeholder="3500000"
                                    @error('salary_max') aria-invalid="true" aria-describedby="salary_max_err" @enderror
                                    class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink tabular-nums"
                                >
                                @error('salary_max')
                                    <p id="salary_max_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endif
                </div>

                <div>
                    <label for="job_description" class="block text-sm font-medium text-ink">
                        Deskripsi Pekerjaan <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <textarea
                        id="job_description"
                        wire:model="description"
                        rows="4"
                        required
                        @error('description') aria-invalid="true" aria-describedby="job_desc_err" @enderror
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                    @error('description')
                        <p id="job_desc_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="job_responsibilities" class="block text-sm font-medium text-ink">Tanggung Jawab (Opsional)</label>
                    <textarea id="job_responsibilities" wire:model="responsibilities" rows="3" class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"></textarea>
                </div>

                <div>
                    <label for="job_requirements" class="block text-sm font-medium text-ink">
                        Kualifikasi Pelamar <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <textarea
                        id="job_requirements"
                        wire:model="requirements"
                        rows="3"
                        placeholder="Tulis satu syarat per baris. Contoh: Minimal pendidikan S1"
                        required
                        @error('requirements') aria-invalid="true" aria-describedby="job_req_err" @enderror
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                    <p class="mt-1 text-xs text-muted">Setiap baris akan tampil sebagai poin di halaman lowongan.</p>
                    @error('requirements')
                        <p id="job_req_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif

        {{-- Step 3: Lamaran --}}
        @if ($step === 3)
            <div class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold text-ink">3. Informasi Penerimaan Lamaran</h2>
                    <p class="mt-1 text-sm text-[#475569]">Pilih kanal tujuan saat pelamar menekan tombol Lamar Sekarang.</p>
                </div>

                <div>
                    <label for="apply_method" class="block text-sm font-medium text-ink">
                        Metode Lamaran <span aria-hidden="true" class="text-danger">*</span>
                    </label>
                    <select id="apply_method" wire:model.live="apply_method" class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                        @foreach ($applyMethods as $method)
                            <option value="{{ $method->value }}">{{ $method->label() }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($apply_method === 'external_url')
                    <div>
                        <label for="apply_url" class="block text-sm font-medium text-ink">
                            Tautan Formulir / Website Lamaran <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="apply_url"
                            type="url"
                            wire:model="apply_url"
                            placeholder="https://..."
                            required
                            @error('apply_url') aria-invalid="true" aria-describedby="apply_url_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('apply_url')
                            <p id="apply_url_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                @else
                    <div>
                        <label for="apply_contact" class="block text-sm font-medium text-ink">
                            {{ $apply_method === 'whatsapp' ? 'Nomor WhatsApp Penerima Lamaran' : 'Alamat Email Penerima Lamaran' }}
                            <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="apply_contact"
                            type="{{ $apply_method === 'email' ? 'email' : 'tel' }}"
                            wire:model="apply_contact"
                            placeholder="{{ $apply_method === 'whatsapp' ? '0812xxxxxxxx' : 'hrd@perusahaan.co.id' }}"
                            required
                            @error('apply_contact') aria-invalid="true" aria-describedby="apply_contact_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('apply_contact')
                            <p id="apply_contact_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div>
                    <label for="apply_instructions" class="block text-sm font-medium text-ink">Instruksi Tambahan untuk Pelamar (Opsional)</label>
                    <textarea
                        id="apply_instructions"
                        wire:model="apply_instructions"
                        rows="3"
                        placeholder="Contoh: Lampirkan CV format PDF dan portofolio singkat."
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    ></textarea>
                </div>
            </div>
        @endif

        {{-- Step 4: Paket & Kontak --}}
        @if ($step === 4)
            <div class="space-y-6">
                <div>
                    <h2 class="text-xl font-semibold text-ink">4. Pilih Paket dan Kontak Pengirim</h2>
                    <p class="mt-1 text-sm text-[#475569]">Kontak pengirim hanya dipakai untuk verifikasi admin dan tidak dipublikasikan di halaman pelacakan.</p>
                </div>

                <div>
                    <span class="block text-sm font-medium text-ink">Paket Pemasangan <span aria-hidden="true" class="text-danger">*</span></span>
                    <div class="mt-2 grid gap-4 md:grid-cols-3">
                        @foreach ($packages as $package)
                            <label
                                for="pkg-{{ $package->id }}"
                                class="flex cursor-pointer flex-col justify-between rounded-[12px] border p-4 transition-colors duration-150 {{ (string) $package_id === (string) $package->id ? 'border-primary bg-[#EFF6FF]' : 'border-border bg-white hover:border-[#CBD5E1]' }}"
                            >
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-base font-semibold text-ink">{{ $package->name }}</span>
                                        <input
                                            id="pkg-{{ $package->id }}"
                                            type="radio"
                                            wire:model.live="package_id"
                                            value="{{ $package->id }}"
                                            class="h-4 w-4 text-primary"
                                        >
                                    </div>
                                    <p class="mt-2 text-2xl font-bold text-ink tabular-nums">
                                        Rp{{ number_format($package->price, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-[#475569]">Aktif {{ $package->duration_days }} hari</p>

                                    @if (is_array($package->features) && count($package->features) > 0)
                                        <ul class="mt-3 space-y-1.5 text-xs text-[#334155]">
                                            @foreach ($package->features as $feature)
                                                <li>- {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('package_id')
                        <p class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="contact_name" class="block text-sm font-medium text-ink">
                            Nama Pengirim <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="contact_name"
                            type="text"
                            wire:model="contact_name"
                            required
                            @error('contact_name') aria-invalid="true" aria-describedby="contact_name_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('contact_name')
                            <p id="contact_name_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-ink">
                            Email Pengirim <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="contact_email"
                            type="email"
                            wire:model="contact_email"
                            required
                            @error('contact_email') aria-invalid="true" aria-describedby="contact_email_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('contact_email')
                            <p id="contact_email_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-ink">
                            WhatsApp Pengirim <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="contact_phone"
                            type="tel"
                            wire:model="contact_phone"
                            required
                            @error('contact_phone') aria-invalid="true" aria-describedby="contact_phone_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('contact_phone')
                            <p id="contact_phone_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="terms_accepted" class="flex min-h-[44px] cursor-pointer items-start gap-2.5 text-sm text-ink">
                        <input
                            id="terms_accepted"
                            type="checkbox"
                            wire:model="terms_accepted"
                            @error('terms_accepted') aria-invalid="true" aria-describedby="terms_err" @enderror
                            class="mt-1 h-4 w-4 rounded border-[#CBD5E1] text-primary"
                        >
                        <span>Saya menjamin lowongan ini sah, bebas pungutan biaya pelamar, dan menyetujui proses moderasi KerjaJambi sebelum tayang.</span>
                    </label>
                    @error('terms_accepted')
                        <p id="terms_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        @endif

        {{-- Step 5: Review & Submit --}}
        @if ($step === 5)
            <div class="space-y-5">
                <div>
                    <h2 class="text-xl font-semibold text-ink">5. Review Pengajuan</h2>
                    <p class="mt-1 text-sm text-[#475569]">Periksa kembali seluruh data sebelum dikirim ke antrean moderasi.</p>
                </div>

                <dl class="grid gap-4 rounded-[10px] border border-border bg-surface p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Perusahaan</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $company_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Posisi Lowongan</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $title }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Kategori dan Lokasi</dt>
                        <dd class="mt-0.5 text-ink">
                            {{ $selectedCategory?->name ?? '-' }} |
                            {{ $selectedDistrict ? "{$selectedDistrict->name}, {$selectedDistrict->city}" : '-' }}
                            @if ($job_village !== '') ({{ $job_village }}) @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Metode Lamaran</dt>
                        <dd class="mt-0.5 text-ink">
                            {{ strtoupper($apply_method) }}: {{ $apply_method === 'external_url' ? $apply_url : $apply_contact }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Paket Dipilih</dt>
                        <dd class="mt-0.5 font-semibold text-ink tabular-nums">
                            {{ $selectedPackage?->name ?? '-' }} (Rp{{ number_format((int) ($selectedPackage?->price ?? 0), 0, ',', '.') }})
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Status Awal</dt>
                        <dd class="mt-0.5 text-ink">Menunggu Review Admin (Tidak Auto-Publish)</dd>
                    </div>
                </dl>
            </div>
        @endif

        <div class="mt-6 flex flex-col-reverse gap-3 border-t border-border pt-5 sm:flex-row sm:items-center sm:justify-between">
            @if ($step > 1)
                <button
                    type="button"
                    wire:click="previousStep"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink hover:bg-surface"
                >
                    Kembali
                </button>
            @else
                <div></div>
            @endif

            @if ($step < 5)
                <button
                    type="button"
                    wire:click="nextStep"
                    wire:loading.attr="disabled"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover disabled:opacity-60"
                >
                    Lanjutkan
                </button>
            @else
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="submit">Kirim Pengajuan Lowongan</span>
                    <span wire:loading wire:target="submit">Mengirim...</span>
                </button>
            @endif
        </div>
    </form>
</div>
