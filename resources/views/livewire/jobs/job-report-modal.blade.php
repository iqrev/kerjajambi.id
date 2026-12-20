<div>
    <button
        type="button"
        wire:click="openModal"
        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-[#475569] transition-colors duration-150 hover:bg-surface hover:text-ink"
    >
        <x-lucide-flag class="h-4 w-4" aria-hidden="true" />
        <span>Laporkan Loker</span>
    </button>

    @if ($open)
        <div
            x-data
            @keydown.escape.window="$wire.closeModal()"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="report-modal-title"
        >
            <div class="fixed inset-0 bg-[#0F172A]/50" wire:click="closeModal" aria-hidden="true"></div>

            <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto overscroll-contain rounded-[12px] border border-border bg-white p-5 md:p-6">
                <div class="flex items-start justify-between gap-4 border-b border-border pb-3">
                    <div>
                        <h2 id="report-modal-title" class="text-lg font-semibold text-ink">Laporkan Lowongan</h2>
                        @if ($jobTitle !== '')
                            <p class="mt-0.5 text-xs text-[#475569]">{{ $jobTitle }}</p>
                        @endif
                    </div>

                    <button
                        type="button"
                        wire:click="closeModal"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                        aria-label="Tutup dialog laporan"
                    >
                        <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>

                @if ($submitted)
                    <div class="mt-4 space-y-4">
                        <div class="rounded-[10px] border border-[#BBF7D0] bg-[#F0FDF4] p-4 text-sm text-[#166534]">
                            <p class="font-semibold">Laporan berhasil dikirim.</p>
                            <p class="mt-1">Tim moderasi KerjaJambi akan meninjau laporan kamu terlebih dahulu. Identitas pelapor tidak ditampilkan ke publik.</p>
                        </div>
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover"
                        >
                            Tutup
                        </button>
                    </div>
                @else
                    <form wire:submit="submit" class="mt-4 space-y-4">
                        @error('rate_limit')
                            <x-error-state title="Batas Laporan Tercapai" :message="$message" />
                        @enderror

                        <div class="hidden" aria-hidden="true">
                            <label for="report-honeypot">Situs Web</label>
                            <input id="report-honeypot" type="text" wire:model="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="report-category" class="block text-sm font-medium text-ink">
                                Alasan Laporan <span aria-hidden="true" class="text-danger">*</span>
                            </label>
                            <select
                                id="report-category"
                                wire:model="category"
                                required
                                @error('category') aria-invalid="true" aria-describedby="report-category-error" @enderror
                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                            >
                                <option value="">Pilih kategori laporan</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                @endforeach
                            </select>
                            @error('category')
                                <p id="report-category-error" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="report-description" class="block text-sm font-medium text-ink">
                                Keterangan Detail <span aria-hidden="true" class="text-danger">*</span>
                            </label>
                            <textarea
                                id="report-description"
                                wire:model="description"
                                rows="4"
                                required
                                placeholder="Jelaskan kendala atau ketidaksesuaian yang kamu temukan..."
                                @error('description') aria-invalid="true" aria-describedby="report-description-error" @enderror
                                class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink placeholder:text-muted"
                            ></textarea>
                            @error('description')
                                <p id="report-description-error" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="report-contact" class="block text-sm font-medium text-ink">
                                Email atau WhatsApp Pelapor (Opsional)
                            </label>
                            <input
                                id="report-contact"
                                type="text"
                                wire:model="reporter_contact"
                                placeholder="Boleh dikosongkan"
                                @error('reporter_contact') aria-invalid="true" aria-describedby="report-contact-error" @enderror
                                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink placeholder:text-muted"
                            >
                            @error('reporter_contact')
                                <p id="report-contact-error" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-end">
                            <button
                                type="button"
                                wire:click="closeModal"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-danger px-5 text-sm font-semibold text-white hover:bg-[#B91C1C] disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="submit">Kirim Laporan</span>
                                <span wire:loading wire:target="submit">Mengirim...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
