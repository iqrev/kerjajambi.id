@props([
    'label' => 'Memuat data...',
    'rows' => 3,
])

<div {{ $attributes->merge(['class' => 'space-y-3', 'role' => 'status', 'aria-live' => 'polite']) }}>
    <p class="text-sm text-[#475569]">{{ $label }}</p>
    @for ($i = 0; $i < $rows; $i++)
        <div class="rounded-[12px] border border-border bg-white p-4">
            <div class="h-4 w-2/5 rounded bg-[#E2E8F0]"></div>
            <div class="mt-2.5 h-3 w-3/5 rounded bg-[#F1F5F9]"></div>
            <div class="mt-3 h-3 w-1/3 rounded bg-[#F1F5F9]"></div>
        </div>
    @endfor
</div>
