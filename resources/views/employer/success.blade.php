<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <div class="mx-auto max-w-2xl space-y-6">
            <section class="rounded-[12px] border border-[#BBF7D0] bg-[#F0FDF4] p-6">
                <div class="flex items-start gap-3">
                    <x-lucide-check-circle-2 class="mt-0.5 h-6 w-6 shrink-0 text-success" aria-hidden="true" />
                    <div>
                        <h1 class="text-2xl font-bold text-ink">Pengajuan Lowongan Diterima</h1>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#334155]">
                            Simpan kode tracking berikut untuk memantau status pembayaran dan hasil review tim moderasi KerjaJambi.
                        </p>
                    </div>
                </div>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-border pb-4">
                    <div>
                        <p class="text-xs font-medium text-[#475569]">Kode Tracking Pengajuan</p>
                        <p class="mt-1 text-2xl font-bold text-primary tabular-nums">{{ $order->tracking_code }}</p>
                    </div>
                    <x-badge variant="pending" />
                </div>

                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Nama Perusahaan</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $order->company->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Posisi Lowongan</dt>
                        <dd class="mt-0.5 font-semibold text-ink">{{ $order->job->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Paket Dipilih</dt>
                        <dd class="mt-0.5 text-ink">{{ $order->package->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Total Tagihan</dt>
                        <dd class="mt-0.5 font-semibold text-ink tabular-nums">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Status Pembayaran</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $order->payment_status->label() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Status Moderasi</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $order->moderation_status->label() }}</dd>
                    </div>
                </dl>

                @php
                    $showPaymentButton = $paymentUrl && $order->payment_status === \App\Enums\PaymentStatus::Pending;
                @endphp

                <div class="flex flex-col gap-3 border-t border-border pt-4 sm:flex-row">
                    @if ($showPaymentButton)
                        <a
                            href="{{ $paymentUrl }}"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover"
                        >
                            Lanjutkan Pembayaran
                        </a>
                    @endif

                    <a
                        href="{{ route('employer.tracking', $order->tracking_code) }}"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-[8px] px-5 text-sm {{ $showPaymentButton ? 'border border-border bg-white font-medium text-ink hover:bg-surface' : 'bg-primary font-semibold text-white hover:bg-primary-hover' }}"
                    >
                        Pantau Status Pengajuan
                    </a>

                    <a
                        href="{{ route('employer.invoice', $order->tracking_code) }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink hover:bg-surface"
                    >
                        Unduh Invoice PDF
                    </a>
                </div>
            </section>

            <x-ecosystem-promo-card placement="employer_success" :order="$order" variant="wide" />
        </div>
    </div>
</x-layouts.app>
