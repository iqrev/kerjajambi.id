@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang kamu cari belum tersedia saat ini.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-[12px] border border-border bg-surface px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full border border-border bg-white text-muted">
        <x-lucide-search-x class="h-6 w-6" aria-hidden="true" />
    </div>
    <h2 class="mt-4 text-lg font-semibold text-ink">{{ $title }}</h2>
    <p class="mx-auto mt-1.5 max-w-md text-sm text-[#475569]">{{ $description }}</p>

    @if ($actionLabel && $actionUrl)
        <div class="mt-5">
            <a
                href="{{ $actionUrl }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
            >
                {{ $actionLabel }}
            </a>
        </div>
    @elseif (trim($slot->toHtml()) !== '')
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
