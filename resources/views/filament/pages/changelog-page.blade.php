<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <x-filament::section>
            <x-slot name="heading">Versi Website Aktif</x-slot>
            <x-slot name="description">
                Nomor versi diperbarui setiap ada penambahan fitur, perbaikan bug, atau perubahan konfigurasi sistem.
            </x-slot>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                <x-filament::badge color="primary" size="lg">
                    v{{ $currentVersion }}
                </x-filament::badge>
                <span style="font-size: 0.875rem; color: #64748B;">
                    Sumber konfigurasi: <code>config/kerjajambi.php</code> &amp; <code>CHANGELOG.md</code>
                </span>
            </div>
        </x-filament::section>

        @forelse ($releases as $release)
            <x-filament::section>
                <x-slot name="heading">
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>Versi {{ $release['version'] }}</span>
                        @if ($release['version'] === $currentVersion)
                            <x-filament::badge color="success" size="sm">Aktif</x-filament::badge>
                        @endif
                    </span>
                </x-slot>

                @if (! empty($release['date']))
                    <x-slot name="description">Tanggal rilis: {{ $release['date'] }}</x-slot>
                @endif

                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach ($release['sections'] as $sectionTitle => $items)
                        <div>
                            <h3 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">
                                {{ $sectionTitle }}
                            </h3>
                            <ul style="list-style: disc; padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.375rem; font-size: 0.875rem; line-height: 1.5;">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @empty
            <x-filament::section>
                <p style="font-size: 0.875rem; color: #64748B;">
                    Belum ada catatan perubahan di file <code>CHANGELOG.md</code>.
                </p>
            </x-filament::section>
        @endforelse
    </div>
</x-filament-panels::page>
