<div>
    <button
        type="button"
        wire:click="openModal"
        class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
    >
        <x-lucide-message-square-text class="h-4 w-4" aria-hidden="true" />
        <span>Buat Pesan Lamaran</span>
    </button>

    @if ($open)
        <div
            x-data="{ copied: false }"
            @keydown.escape.window="$wire.closeModal()"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="message-modal-title"
        >
            <div class="fixed inset-0 bg-[#0F172A]/50" wire:click="closeModal" aria-hidden="true"></div>

            <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto overscroll-contain rounded-[12px] border border-border bg-white p-5 md:p-6">
                <div class="flex items-start justify-between gap-4 border-b border-border pb-3">
                    <div>
                        <h2 id="message-modal-title" class="text-lg font-semibold text-ink">Generator Pesan Lamaran</h2>
                        @if ($job)
                            <p class="mt-0.5 text-xs text-[#475569]">{{ $job->title }}</p>
                        @endif
                    </div>

                    <button
                        type="button"
                        wire:click="closeModal"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                        aria-label="Tutup generator pesan"
                    >
                        <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                    </button>
                </div>

                <form wire:submit="generateMessage" class="mt-4 space-y-4">
                    <div class="hidden" aria-hidden="true">
                        <label for="msg_website_hp">Website</label>
                        <input id="msg_website_hp" type="text" wire:model="website_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label for="msg_channel" class="block text-sm font-medium text-ink">
                            Format Pesan
                        </label>
                        <select
                            id="msg_channel"
                            wire:model="channel"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3 pr-10 text-sm text-ink"
                        >
                            <option value="whatsapp">WhatsApp - Santai Sopan</option>
                            <option value="email">Email - Formal (Subject & Body)</option>
                        </select>
                    </div>

                    <div>
                        <label for="msg_applicant_name" class="block text-sm font-medium text-ink">
                            Nama Lengkap Kamu <span aria-hidden="true" class="text-danger">*</span>
                        </label>
                        <input
                            id="msg_applicant_name"
                            type="text"
                            wire:model="applicant_name"
                            placeholder="Contoh: Rizky Pratama"
                            required
                            @error('applicant_name') aria-invalid="true" aria-describedby="msg_name_err" @enderror
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('applicant_name')
                            <p id="msg_name_err" class="mt-1 text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="msg_applicant_summary" class="block text-sm font-medium text-ink">
                            Pendidikan / Pengalaman Singkat (Opsional)
                        </label>
                        <textarea
                            id="msg_applicant_summary"
                            wire:model="applicant_summary"
                            rows="2"
                            placeholder="Contoh: Lulusan S1 Manajemen dengan pengalaman kasir 1 tahun"
                            class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover disabled:opacity-60"
                    >
                        <span wire:loading.remove wire:target="generateMessage">
                            {{ $generated_body !== '' ? 'Buat Ulang Pesan' : 'Buat Pesan Lamaran' }}
                        </span>
                        <span wire:loading wire:target="generateMessage">Menyusun pesan...</span>
                    </button>
                </form>

                @if ($generated_body !== '')
                    <div class="mt-5 space-y-3 border-t border-border pt-4">
                        @if ($generated_subject !== '')
                            <div class="rounded-[8px] border border-border bg-surface p-3">
                                <p class="text-xs font-medium text-muted">Subject Email</p>
                                <p class="mt-1 text-sm font-semibold text-ink">{{ $generated_subject }}</p>
                            </div>
                        @endif

                        <div class="rounded-[8px] border border-border bg-surface p-3">
                            <p class="text-xs font-medium text-muted">Isi Pesan</p>
                            <div x-ref="generatedBody" class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink">{{ $generated_body }}</div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button
                                type="button"
                                @click="navigator.clipboard?.writeText($refs.generatedBody.innerText); copied = true; setTimeout(() => copied = false, 2000)"
                                class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface"
                            >
                                <span x-show="!copied">Salin Teks</span>
                                <span x-show="copied" x-cloak>Tersalin!</span>
                            </button>

                            @if ($whatsappUrl)
                                <a
                                    href="{{ $whatsappUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-hover"
                                >
                                    Buka WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
