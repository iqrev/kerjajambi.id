@props([
    'variant' => 'verified',
])

@php
    $styles = match ($variant) {
        'verified' => 'bg-[#DCFCE7] text-[#166534]',
        'featured' => 'bg-[#DBEAFE] text-[#1E40AF]',
        'urgent' => 'bg-[#FEF3C7] text-[#92400E]',
        'expired' => 'bg-[#F1F5F9] text-[#475569]',
        'pending' => 'bg-[#FEF3C7] text-[#92400E]',
        default => 'bg-[#F1F5F9] text-[#475569]',
    };

    $labels = [
        'verified' => 'Terverifikasi',
        'featured' => 'Unggulan',
        'urgent' => 'Segera',
        'expired' => 'Kedaluwarsa',
        'pending' => 'Menunggu Review',
    ];

    $label = trim($slot->toHtml()) !== '' ? $slot : ($labels[$variant] ?? 'Status');
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium {$styles}"]) }}>
    @if ($variant === 'verified')
        <x-lucide-badge-check class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
    @elseif ($variant === 'featured')
        <x-lucide-star class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
    @elseif ($variant === 'urgent' || $variant === 'pending')
        <x-lucide-clock class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
    @endif
    <span>{{ $label }}</span>
</span>
