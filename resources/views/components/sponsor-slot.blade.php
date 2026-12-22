@props([
    'placement' => 'homepage',
])

@php
    $placementEnum = $placement instanceof \App\Enums\SponsorPlacement
        ? $placement
        : \App\Enums\SponsorPlacement::tryFrom((string) $placement);

    $slotEnabled = $placementEnum ? \App\Models\Setting::isAdSlotEnabled($placementEnum) : false;

    $sponsor = $placementEnum
        ? \App\Models\Sponsor::query()->activeForPlacement($placementEnum)->first()
        : null;

    if ($sponsor) {
        app(\App\Services\Analytics\SponsorAnalyticsService::class)->recordImpression($sponsor, request()->ip());
    }

    $recommendedSize = $placementEnum?->recommendedSize() ?? '728 x 90 px';
    $slotLabel = $placementEnum?->label() ?? 'Space Iklan';
    $isCareerInfo = $placementEnum === \App\Enums\SponsorPlacement::CareerInfo;
    $isWideHomepage = $placementEnum === \App\Enums\SponsorPlacement::Homepage;
    $isRail = in_array($placementEnum, [
        \App\Enums\SponsorPlacement::LeftRail,
        \App\Enums\SponsorPlacement::RightRail,
    ], true);
    $isSidebar = in_array($placementEnum, [
        \App\Enums\SponsorPlacement::JobListing,
        \App\Enums\SponsorPlacement::JobDetail,
    ], true);

    $waDigits = preg_replace('/[^0-9]/', '', (string) \App\Models\Setting::getValue('contact_whatsapp', '6281270001234'));
    $waMessage = $isCareerInfo
        ? "Halo Admin KerjaJambi, saya tertarik menjadi partner di halaman {$slotLabel}."
        : "Halo Admin KerjaJambi, saya tertarik memasang iklan di space {$slotLabel} ({$recommendedSize}).";
    $waAdUrl = 'https://wa.me/'.$waDigits.'?text='.rawurlencode($waMessage);
@endphp

@if ($sponsor || $slotEnabled)
    @if ($sponsor)
        @php
            $bannerImage = $sponsor->banner ?: $sponsor->logo;
        @endphp
        @if ($isCareerInfo)
            <aside class="overflow-hidden rounded-[10px] border border-border bg-surface p-5" aria-label="Informasi Partner">
                @if ($bannerImage)
                    <a href="{{ route('sponsors.click', $sponsor) }}" target="_blank" rel="noopener noreferrer sponsored" class="mb-4 block overflow-hidden rounded-[8px] border border-border bg-white">
                        <img
                            src="{{ asset('storage/'.$bannerImage) }}"
                            alt="{{ $sponsor->name }}"
                            class="block h-auto max-h-52 w-full object-contain"
                            loading="lazy"
                        >
                    </a>
                @endif
                <span class="inline-block rounded border border-border bg-white px-2 py-0.5 text-[11px] font-medium text-[#475569]">Partner</span>
                <h2 class="mt-2 text-base font-semibold text-ink">{{ $sponsor->name }}</h2>
                @if (filled($sponsor->description))
                    <p class="mt-1 text-sm leading-relaxed text-[#475569]">{{ $sponsor->description }}</p>
                @endif
                <a
                    href="{{ route('sponsors.click', $sponsor) }}"
                    target="_blank"
                    rel="noopener noreferrer sponsored"
                    class="mt-4 inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
                >
                    Kunjungi Partner
                </a>
            </aside>
        @elseif ($isRail)
            <aside class="h-[600px] w-full overflow-hidden rounded-[10px] border border-border bg-white" aria-label="Sponsor {{ $slotLabel }}">
                @if ($bannerImage)
                    <a href="{{ route('sponsors.click', $sponsor) }}" target="_blank" rel="noopener noreferrer sponsored" class="group relative block h-full w-full overflow-hidden">
                        <img
                            src="{{ asset('storage/'.$bannerImage) }}"
                            alt="{{ $sponsor->name }}"
                            class="block h-full w-full object-cover"
                            loading="lazy"
                        >
                        <span class="absolute right-2 top-2 rounded border border-border bg-white/90 px-1.5 py-0.5 text-[10px] font-medium text-[#475569]">Sponsor</span>
                    </a>
                @else
                    <div class="flex h-full flex-col p-3">
                        <span class="inline-block self-start rounded border border-border bg-surface px-2 py-0.5 text-[10px] font-medium text-[#475569]">Sponsor</span>
                        <h2 class="mt-3 break-words text-sm font-semibold leading-snug text-ink">{{ $sponsor->name }}</h2>
                        @if (filled($sponsor->description))
                            <p class="mt-2 line-clamp-6 text-xs leading-relaxed text-[#475569]">{{ $sponsor->description }}</p>
                        @endif
                        <a
                            href="{{ route('sponsors.click', $sponsor) }}"
                            target="_blank"
                            rel="noopener noreferrer sponsored"
                            class="mt-auto inline-flex min-h-[38px] items-center justify-center rounded-[8px] bg-primary px-2 text-center text-xs font-semibold text-white"
                        >
                            Kunjungi Situs
                        </a>
                    </div>
                @endif
            </aside>
        @elseif ($bannerImage)
            <aside aria-label="Informasi Sponsor">
                <a
                    href="{{ route('sponsors.click', $sponsor) }}"
                    target="_blank"
                    rel="noopener noreferrer sponsored"
                    class="group relative block overflow-hidden rounded-[10px] border border-border bg-white transition-all duration-150 hover:border-primary/40 hover:shadow-[0_6px_18px_-6px_rgba(15,23,42,0.1)]"
                >
                    <img
                        src="{{ asset('storage/'.$bannerImage) }}"
                        alt="{{ $sponsor->name }}"
                        class="block h-auto w-full object-cover"
                        loading="lazy"
                    >
                    <span class="absolute right-2 top-2 rounded border border-border bg-white/90 px-1.5 py-0.5 text-[10px] font-medium text-[#475569]">
                        Sponsor
                    </span>
                </a>
            </aside>
        @else
            <aside class="rounded-[10px] border border-border bg-surface p-4 md:p-5" aria-label="Informasi Sponsor">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <span class="inline-block rounded border border-border bg-white px-2 py-0.5 text-[11px] font-medium text-[#475569]">
                            Sponsor
                        </span>
                        <p class="mt-1.5 truncate text-base font-semibold text-ink">{{ $sponsor->name }}</p>
                    </div>
                    <a
                        href="{{ route('sponsors.click', $sponsor) }}"
                        target="_blank"
                        rel="noopener noreferrer sponsored"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
                    >
                        Kunjungi Situs
                    </a>
                </div>
            </aside>
        @endif
    @else
        <aside
            class="overflow-hidden rounded-[10px] border-2 border-dashed border-[#CBD5E1] bg-surface"
            aria-label="{{ $isRail ? 'Slot Sponsor '.$slotLabel.' Tersedia' : ($isCareerInfo ? 'Slot Partner Tersedia' : 'Space Iklan Tersedia') }}"
        >
            @if ($isRail)
                <a
                    href="{{ $waAdUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex h-[600px] w-full flex-col items-center justify-center gap-3 p-3 text-center transition-colors duration-150 hover:bg-white/70"
                >
                    <div class="flex h-10 w-10 items-center justify-center rounded-[10px] border border-border bg-white text-muted">
                        <x-lucide-image class="h-5 w-5" aria-hidden="true" />
                    </div>
                    <p class="text-xs font-bold tracking-tight text-ink">{{ $recommendedSize }}</p>
                    <p class="text-xs font-medium leading-snug text-[#475569]">Slot Sponsor Tersedia</p>
                    <span class="inline-flex min-h-[36px] w-full items-center justify-center rounded-[8px] bg-primary px-2 text-xs font-semibold text-white">
                        Pasang Iklan
                    </span>
                </a>
            @elseif ($isSidebar)
                <a
                    href="{{ $waAdUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex aspect-[300/250] w-full flex-col items-center justify-center gap-2 p-5 text-center transition-colors duration-150 hover:bg-white/70"
                >
                    <div class="flex h-12 w-12 items-center justify-center rounded-[10px] border border-border bg-white text-muted">
                        <x-lucide-image class="h-6 w-6" aria-hidden="true" />
                    </div>
                    <p class="text-sm font-bold tracking-tight text-ink">{{ $recommendedSize }}</p>
                    <p class="text-xs font-medium text-[#475569]">Space Iklan Tersedia ({{ $slotLabel }})</p>
                    <span class="mt-1 inline-flex items-center rounded-[6px] bg-primary px-3 py-1.5 text-xs font-semibold text-white">
                        Pasang Iklan
                    </span>
                </a>
            @else
                <a
                    href="{{ $waAdUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex {{ $isWideHomepage ? 'min-h-[200px]' : 'min-h-[96px]' }} w-full flex-col items-center justify-between gap-3 px-5 py-4 transition-colors duration-150 hover:bg-white/70 sm:flex-row"
                >
                    <div class="flex items-center gap-3.5 text-left">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[10px] border border-border bg-white text-muted">
                            <x-lucide-image class="h-6 w-6" aria-hidden="true" />
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded border border-border bg-white px-2 py-0.5 text-[11px] font-semibold text-ink">
                                    {{ $recommendedSize }}
                                </span>
                                <span class="text-xs font-medium text-[#475569]">{{ $isCareerInfo ? 'Slot Partner Tersedia' : 'Space Iklan Tersedia' }}</span>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-ink">{{ $slotLabel }}</p>
                        </div>
                    </div>

                    <span class="inline-flex min-h-[38px] w-full shrink-0 items-center justify-center rounded-[8px] bg-primary px-4 text-xs font-semibold text-white sm:w-auto">
                        {{ $isCareerInfo ? 'Jadi Partner' : 'Pasang Iklan' }}
                    </span>
                </a>
            @endif
        </aside>
    @endif
@endif
