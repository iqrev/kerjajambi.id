@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-surface px-4 text-sm font-medium text-muted">
                    Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
                >
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs font-medium text-[#475569] tabular-nums">
                Halaman {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-surface"
                >
                    Berikutnya
                </a>
            @else
                <span class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-surface px-4 text-sm font-medium text-muted">
                    Berikutnya
                </span>
            @endif
        </div>

        <p class="hidden text-sm text-[#475569] tabular-nums sm:block">
            Menampilkan <span class="font-medium text-ink">{{ $paginator->firstItem() }}</span> sampai <span class="font-medium text-ink">{{ $paginator->lastItem() }}</span> dari <span class="font-medium text-ink">{{ $paginator->total() }}</span> lowongan
        </p>

        <div class="hidden items-center gap-1.5 sm:flex">
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Halaman sebelumnya"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-muted"
                >
                    <x-lucide-chevron-left class="h-4 w-4" aria-hidden="true" />
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Halaman sebelumnya"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-white text-ink transition-colors duration-150 hover:bg-surface"
                >
                    <x-lucide-chevron-left class="h-4 w-4" aria-hidden="true" />
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex h-10 min-w-[40px] items-center justify-center px-2 text-sm text-muted">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span
                                aria-current="page"
                                class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[8px] border border-primary bg-primary px-3 text-sm font-semibold text-white tabular-nums"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                aria-label="Halaman {{ $page }}"
                                class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[8px] border border-border bg-white px-3 text-sm font-medium text-ink tabular-nums transition-colors duration-150 hover:bg-surface"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Halaman berikutnya"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-white text-ink transition-colors duration-150 hover:bg-surface"
                >
                    <x-lucide-chevron-right class="h-4 w-4" aria-hidden="true" />
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Halaman berikutnya"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-border bg-surface text-muted"
                >
                    <x-lucide-chevron-right class="h-4 w-4" aria-hidden="true" />
                </span>
            @endif
        </div>
    </nav>
@endif
