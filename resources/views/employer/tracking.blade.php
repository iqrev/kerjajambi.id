<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tracking '.$order->tracking_code]]" />

        <div class="mx-auto max-w-2xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-3xl">
                    Status Pengajuan Lowongan
                </h1>
                <p class="mt-2 text-sm text-[#475569]">
                    Kode Tracking: <strong class="text-ink tabular-nums">{{ $order->tracking_code }}</strong>
                </p>
            </div>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-5">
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
                        <dt class="text-xs font-medium text-[#475569]">Tanggal Pengajuan</dt>
                        <dd class="mt-0.5 text-ink">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Nomor Invoice</dt>
                        <dd class="mt-0.5 font-medium text-ink tabular-nums">{{ $order->invoice_number }}</dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Paket dan Nominal</dt>
                        <dd class="mt-0.5 font-semibold text-ink tabular-nums">
                            {{ $order->package->name }} (Rp{{ number_format($order->total_amount, 0, ',', '.') }})
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium text-[#475569]">Status Pembayaran</dt>
                        <dd class="mt-1 font-semibold text-ink">{{ $order->payment_status->label() }}</dd>
                    </div>

                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium text-[#475569]">Status Moderasi</dt>
                        <dd class="mt-1 flex items-center gap-2">
                            @if ($order->moderation_status === \App\Enums\ModerationStatus::Approved)
                                <x-badge variant="verified">Disetujui dan Tayang</x-badge>
                            @elseif ($order->moderation_status === \App\Enums\ModerationStatus::Rejected)
                                <span class="inline-flex items-center rounded-md bg-[#FEE2E2] px-2.5 py-0.5 text-xs font-medium text-[#991B1B]">
                                    Ditolak
                                </span>
                            @else
                                <x-badge variant="pending" />
                            @endif
                        </dd>
                    </div>

                    @if ($order->admin_notes || $order->job->rejection_reason)
                        <div class="sm:col-span-2 rounded-[8px] border border-border bg-surface p-3">
                            <dt class="text-xs font-semibold text-ink">Catatan Tim Moderasi</dt>
                            <dd class="mt-1 text-sm text-[#334155]">
                                {{ $order->admin_notes ?: $order->job->rejection_reason }}
                            </dd>
                        </div>
                    @endif
                </dl>

                <div class="flex flex-col gap-3 border-t border-border pt-4 sm:flex-row">
                    <a
                        href="{{ route('employer.invoice', $order->tracking_code) }}"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink hover:bg-surface"
                    >
                        <x-lucide-file-text class="h-4 w-4" aria-hidden="true" />
                        <span>Unduh Invoice PDF</span>
                    </a>

                    @if ($order->job->status === \App\Enums\JobStatus::Published)
                        <a
                            href="{{ route('jobs.show', $order->job->slug) }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-hover"
                        >
                            Lihat Lowongan Tayang
                        </a>
                    @endif
                </div>
            </section>

            <x-ecosystem-promo-card placement="employer_tracking" :order="$order" variant="wide" />
        </div>
    </div>
</x-layouts.app>
