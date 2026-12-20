<div @if ($shouldPoll) wire:poll.3s @endif class="space-y-6">
    <div class="rounded-[12px] border border-border bg-white p-6 md:p-8 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-border pb-4">
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-muted">Kode Tracking CV ATS</p>
                <p class="mt-1 text-xl font-bold text-ink tabular-nums">{{ $cv->tracking_code }}</p>
                @if ($cv->job)
                    <p class="mt-1 text-sm text-[#475569]">
                        Target posisi: <span class="font-medium text-ink">{{ $cv->job->title }}</span>
                        @if ($cv->job->company)
                            ({{ $cv->job->company->name }})
                        @endif
                    </p>
                @endif
            </div>

            <div class="text-left sm:text-right">
                <p class="text-xs font-medium text-muted">Tarif Layanan</p>
                <p class="mt-1 text-lg font-bold text-ink tabular-nums">
                    Rp{{ number_format($cv->amount, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-[10px] border border-border bg-surface p-4">
                <p class="text-xs font-medium text-muted">Status Pembayaran</p>
                <p class="mt-1 text-base font-semibold text-ink">
                    {{ $cv->payment_status->label() }}
                </p>
            </div>

            <div class="rounded-[10px] border border-border bg-surface p-4">
                <p class="text-xs font-medium text-muted">Status Pemrosesan AI</p>
                <p class="mt-1 text-base font-semibold text-ink">
                    {{ $cv->processing_status->label() }}
                </p>
            </div>
        </div>

        @if ($cv->processing_status === \App\Enums\CvProcessingStatus::WaitingPayment)
            <div class="rounded-[10px] border border-[#FCD34D] bg-[#FFFBEB] p-4 text-sm text-[#92400E]">
                <p class="font-semibold">Menunggu Konfirmasi Pembayaran</p>
                <p class="mt-1 leading-relaxed">
                    Penyusunan CV ATS 1 kolom akan otomatis dijalankan segera setelah pembayaran terkonfirmasi oleh gateway pembayaran. Simpan kode tracking <span class="font-semibold tabular-nums">{{ $cv->tracking_code }}</span> untuk memantau hasilmu.
                </p>
            </div>
        @elseif ($shouldPoll)
            <div class="rounded-[10px] border border-primary/30 bg-[#EFF6FF] p-4 text-sm text-[#1E40AF]">
                <p class="font-semibold">Sedang Menyusun CV ATS Satu Kolom</p>
                <p class="mt-1 leading-relaxed">
                    Sistem sedang merapikan struktur pengalaman dan keahlianmu ke format PDF ATS. Halaman ini akan diperbarui otomatis dalam beberapa detik.
                </p>
            </div>
        @elseif ($downloadUrl !== null)
            <div class="rounded-[10px] border border-[#86EFAC] bg-[#F0FDF4] p-5 space-y-4">
                <div class="flex items-start gap-3">
                    <x-lucide-circle-check class="mt-0.5 h-5 w-5 shrink-0 text-success" aria-hidden="true" />
                    <div>
                        <p class="text-base font-semibold text-[#166534]">CV ATS Kamu Sudah Siap Diunduh</p>
                        <p class="mt-1 text-sm text-[#166534]">
                            Demi menjaga privasi sesuai UU PDP, berkas CV asli dan hasil PDF hanya berlaku hingga
                            <span class="font-semibold tabular-nums">{{ $cv->download_expires_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                            lalu terhapus otomatis dari server.
                        </p>
                    </div>
                </div>

                <div>
                    <a
                        href="{{ $downloadUrl }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                    >
                        <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                        <span>Unduh CV ATS (PDF)</span>
                    </a>
                </div>
            </div>
        @elseif ($cv->processing_status === \App\Enums\CvProcessingStatus::Failed)
            <div class="rounded-[10px] border border-[#FECACA] bg-[#FEF2F2] p-4 text-sm text-danger">
                <p class="font-semibold">Pemrosesan Mengalami Kendala</p>
                <p class="mt-1 leading-relaxed">
                    {{ $cv->error_message ?: 'Silakan hubungi tim KerjaJambi dengan menyertakan kode tracking di atas.' }}
                </p>
            </div>
        @elseif ($cv->processing_status === \App\Enums\CvProcessingStatus::Expired || $cv->download_expires_at?->isPast())
            <div class="rounded-[10px] border border-border bg-surface p-5 space-y-3">
                <p class="text-base font-semibold text-ink">Masa Retensi 24 Jam Telah Berakhir</p>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Sesuai kebijakan privasi UU PDP, berkas CV asli dan hasil PDF untuk kode <span class="font-medium text-ink tabular-nums">{{ $cv->tracking_code }}</span> telah dihapus permanen dari penyimpanan.
                </p>
                <a
                    href="{{ route('career.cv') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    Buat CV ATS Baru
                </a>
            </div>
        @endif

        <p class="text-xs text-muted">
            Catatan privasi: Halaman status publik tidak menampilkan email, nomor WhatsApp, maupun isi berkas CV kamu.
        </p>
    </div>
</div>
