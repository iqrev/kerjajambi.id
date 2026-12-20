@props([
    'id' => 'modal-dialog',
    'title' => 'Informasi',
    'titleId' => null,
    'openVar' => null,
])

@php
    $resolvedTitleId = $titleId ?? $id.'-title';
@endphp

@if ($openVar)
    <div
        x-show="{{ $openVar }}"
        x-cloak
        @keydown.escape.window="{{ $openVar }} = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="{{ $resolvedTitleId }}"
    >
        <div
            class="fixed inset-0 bg-[#0F172A]/50"
            @click="{{ $openVar }} = false"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto overscroll-contain rounded-[12px] border border-border bg-white p-5 md:p-6">
            <div class="flex items-start justify-between gap-4 border-b border-border pb-3">
                <h2 id="{{ $resolvedTitleId }}" class="text-lg font-semibold text-ink">{{ $title }}</h2>
                <button
                    type="button"
                    @click="{{ $openVar }} = false"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                    aria-label="Tutup dialog"
                >
                    <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
            <div class="mt-4">
                {{ $slot }}
            </div>
        </div>
    </div>
@else
    <dialog
        id="{{ $id }}"
        closedby="any"
        aria-labelledby="{{ $resolvedTitleId }}"
        class="m-auto w-full max-w-lg rounded-[12px] border border-border bg-white p-5 text-ink md:p-6"
    >
        <div class="flex items-start justify-between gap-4 border-b border-border pb-3">
            <h2 id="{{ $resolvedTitleId }}" class="text-lg font-semibold text-ink">{{ $title }}</h2>
            <form method="dialog">
                <button
                    type="submit"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border text-ink hover:bg-surface"
                    aria-label="Tutup dialog"
                >
                    <x-lucide-x class="h-5 w-5" aria-hidden="true" />
                </button>
            </form>
        </div>
        <div class="mt-4">
            {{ $slot }}
        </div>
    </dialog>
@endif
