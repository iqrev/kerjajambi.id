@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav aria-label="Breadcrumb" class="mb-4 text-xs md:text-sm text-[#475569]">
        <ol class="flex flex-wrap items-center gap-1.5">
            @foreach ($items as $index => $item)
                <li class="inline-flex items-center gap-1.5">
                    @if ($index > 0)
                        <x-lucide-chevron-right class="h-3.5 w-3.5 text-muted" aria-hidden="true" />
                    @endif
                    @if (! empty($item['url']) && $index < count($items) - 1)
                        <a href="{{ $item['url'] }}" class="hover:text-primary hover:underline">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="font-medium text-ink" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
