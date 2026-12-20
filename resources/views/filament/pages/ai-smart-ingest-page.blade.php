<x-filament-panels::page>
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-xl border border-gray-200 bg-white p-5 space-y-4 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">1. Sumber Lowongan</h2>

            <div>
                <label for="ingest-mode" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Mode Input</label>
                <select
                    id="ingest-mode"
                    wire:model.live="input_mode"
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                >
                    <option value="text">Paste Teks / Broadcast WhatsApp</option>
                    <option value="image">Unggah Poster Gambar (JPG/PNG/WebP)</option>
                    <option value="url">Ambil dari URL Publik</option>
                </select>
            </div>

            <form wire:submit="extract" class="space-y-4">
                @if ($input_mode === 'text')
                    <div>
                        <label for="raw-text" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Teks Lowongan</label>
                        <textarea
                            id="raw-text"
                            wire:model="raw_text"
                            rows="10"
                            placeholder="Tempel teks lowongan dari WhatsApp atau caption media sosial..."
                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white p-3 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        ></textarea>
                        @error('raw_text')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @elseif ($input_mode === 'image')
                    <div>
                        <label for="poster-image" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Poster Lowongan (maks 3 MB)</label>
                        <input
                            id="poster-image"
                            type="file"
                            wire:model="poster_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                        @error('poster_image')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @else
                    <div>
                        <label for="source-url" class="block text-sm font-medium text-gray-700 dark:text-gray-200">URL Halaman Lowongan</label>
                        <input
                            id="source-url"
                            type="url"
                            wire:model="source_url"
                            placeholder="https://..."
                            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                        @error('source_url')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-500 disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="extract">Ekstrak & Analisis Risiko</span>
                    <span wire:loading wire:target="extract">Memproses Ekstraksi...</span>
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 rounded-xl border border-gray-200 bg-white p-5 space-y-4 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">2. Review Hasil Sebelum Masuk Antrian</h2>

            @if ($currentIngestionId === null)
                <p class="text-sm text-gray-500">
                    Masukkan sumber lowongan di sebelah kiri lalu klik Ekstrak untuk meninjau hasilnya di sini. Semua hasil disimpan sebagai Menunggu Review (zero auto-publish).
                </p>
            @else
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-xs space-y-1 dark:border-gray-700 dark:bg-gray-800">
                    <p class="font-semibold text-gray-900 dark:text-white">
                        Skor Risiko Penipuan: {{ $scamRiskScore }} / 100 ({{ $scamRiskLabel }})
                    </p>
                    <p class="text-gray-600 dark:text-gray-300">{{ $scamRiskNotes }}</p>
                    @if ($duplicateJobId)
                        <p class="font-semibold text-amber-700 dark:text-amber-400">
                            Peringatan: Terdeteksi kemungkinan duplikat dengan Lowongan ID #{{ $duplicateJobId }}.
                        </p>
                    @endif
                </div>

                <form wire:submit="saveAsPendingJob" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Nama Perusahaan *</label>
                            <input type="text" wire:model="company_name" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            @error('company_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Nama Posisi *</label>
                            <input type="text" wire:model="job_title" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            @error('job_title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Kategori *</label>
                            <select wire:model="category_id" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Kecamatan / Wilayah Jambi *</label>
                            <select wire:model="district_id" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                <option value="">Pilih kecamatan</option>
                                @foreach ($districts as $dist)
                                    <option value="{{ $dist->id }}">{{ $dist->name }} ({{ $dist->city }})</option>
                                @endforeach
                            </select>
                            @error('district_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Deskripsi Pekerjaan *</label>
                        <textarea wire:model="description" rows="4" required class="mt-1 block w-full rounded-lg border border-gray-300 bg-white p-3 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white"></textarea>
                        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Cara Melamar</label>
                            <select wire:model="apply_method" class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                                @foreach ($applyMethods as $method)
                                    <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Kontak Lamaran</label>
                            <input type="text" wire:model="apply_contact" class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-200">Alamat Penempatan</label>
                            <input type="text" wire:model="address" class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-success-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-success-500"
                    >
                        Simpan ke Antrian Moderasi (Pending Review)
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-filament-panels::page>
