<div>
    @if ($isOpen)
        <div
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="changelog-release-title"
        wire:keydown.escape.window="close"
        wire:click="close"
        >
            <section class="w-full max-w-xl rounded-xl border border-gray-200 bg-white p-5 shadow-xl dark:border-gray-700 dark:bg-gray-900 sm:p-6" wire:click.stop>
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <p class="mb-1 text-sm font-medium text-primary-600 dark:text-primary-400">Pembaruan terbaru</p>
                    <h2 id="changelog-release-title" class="text-xl font-semibold text-gray-950 dark:text-white">
                        Yang baru di KerjaJambi v{{ $version }}
                    </h2>
                    @if ($releaseDate)
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tanggal rilis: {{ $releaseDate }}</p>
                    @endif
                </div>
                <button
                    type="button"
                    wire:click="close"
                    aria-label="Tutup pemberitahuan changelog"
                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    <x-filament::icon icon="heroicon-m-x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="max-h-[60vh] space-y-4 overflow-y-auto pr-1 text-sm leading-6 text-gray-700 dark:text-gray-200">
                @foreach ($sections as $section => $items)
                    <div>
                        <h3 class="mb-1 font-semibold text-gray-950 dark:text-white">{{ $section }}</h3>
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($items as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 dark:border-gray-700 sm:flex-row sm:justify-end">
                <a
                    href="{{ \App\Filament\Pages\ChangelogPage::getUrl() }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 px-4 text-sm font-medium text-gray-800 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-100 dark:hover:bg-gray-800"
                >
                    Lihat changelog lengkap
                </a>
                <button
                    type="button"
                    wire:click="close"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg bg-primary-600 px-4 text-sm font-semibold text-white hover:bg-primary-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2"
                >
                    Mengerti
                </button>
            </div>
            </section>
        </div>
    @endif
</div>
