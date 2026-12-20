@props([
    'title' => 'Terjadi kendala saat memproses permintaan',
    'message' => 'Silakan periksa kembali isian kamu atau coba beberapa saat lagi.',
])

<div {{ $attributes->merge(['class' => 'rounded-[12px] border border-[#FECACA] bg-[#FEF2F2] p-4 text-sm text-[#991B1B]', 'role' => 'alert']) }}>
    <div class="flex items-start gap-3">
        <x-lucide-alert-circle class="mt-0.5 h-5 w-5 shrink-0 text-danger" aria-hidden="true" />
        <div>
            <p class="font-semibold">{{ $title }}</p>
            <p class="mt-0.5">{{ $message }}</p>
            @if (trim($slot->toHtml()) !== '')
                <div class="mt-3">{{ $slot }}</div>
            @endif
        </div>
    </div>
</div>
