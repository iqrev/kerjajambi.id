@props([
    'placement' => 'employer_success',
    'order' => null,
    'variant' => 'wide',
])

@php
    $promoService = app(\App\Services\Promo\EcosystemPromoService::class);
    $enabled = $promoService->isEnabled();
    $offer = $enabled
        ? ($order instanceof \App\Models\EmployerOrder
            ? $promoService->resolveEmployerOffer($order, $placement)
            : $promoService->buildDefaultOffer($placement))
        : null;
@endphp

@if ($enabled && $offer)
    <aside
        class="rounded-[12px] border border-border bg-surface {{ $variant === 'compact' ? 'p-4' : 'p-5' }}"
        aria-label="Layanan Pembuatan Website"
    >
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded border border-border bg-white px-2 py-0.5 text-[11px] font-medium text-[#475569]">
                <x-lucide-globe class="h-3.5 w-3.5 text-primary" aria-hidden="true" />
                <span>{{ $offer['badge'] }}</span>
            </span>
        </div>

        @if ($variant === 'compact')
            <p class="mt-2.5 text-sm font-semibold text-ink">{{ $offer['title'] }}</p>
            <p class="mt-1 text-xs leading-relaxed text-[#475569]">
                {{ $offer['description'] }}
            </p>
            @if (! empty($offer['voucher_note']))
                <p class="mt-2 rounded-[8px] border border-border bg-white px-3 py-2 text-xs leading-relaxed text-[#334155]">
                    {{ $offer['voucher_note'] }}
                </p>
            @endif
            <div class="mt-3 flex flex-col gap-2">
                <a
                    href="{{ $offer['whatsapp_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] bg-primary px-3 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    <x-lucide-message-circle class="h-4 w-4" aria-hidden="true" />
                    <span>Konsultasi Website</span>
                </a>
                <a
                    href="{{ $offer['website_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-[44px] w-full items-center justify-center gap-1.5 rounded-[8px] border border-border bg-white px-3 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
                >
                    <span>Lihat Portofolio</span>
                    <x-lucide-external-link class="h-3.5 w-3.5 text-[#475569]" aria-hidden="true" />
                </a>
            </div>
        @else
            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-1.5">
                    <p class="text-base font-semibold text-ink">{{ $offer['title'] }}</p>
                    <p class="text-sm leading-relaxed text-[#475569]">
                        {{ $offer['description'] }}
                    </p>
                    @if (! empty($offer['voucher_note']))
                        <p class="text-xs font-medium text-primary">
                            {{ $offer['voucher_note'] }}
                        </p>
                    @endif
                </div>
                <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                    <a
                        href="{{ $offer['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                    >
                        <x-lucide-message-circle class="h-4 w-4" aria-hidden="true" />
                        <span>Konsultasi Website</span>
                    </a>
                    <a
                        href="{{ $offer['website_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
                    >
                        <span>Lihat Layanan</span>
                        <x-lucide-external-link class="h-3.5 w-3.5 text-[#475569]" aria-hidden="true" />
                    </a>
                </div>
            </div>
        @endif
    </aside>
@endif
