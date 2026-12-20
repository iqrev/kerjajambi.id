<x-filament-panels::page>
    <div x-data="{ copied: false }" style="display: flex; flex-direction: column; gap: 1.5rem;">
        <x-filament::section>
            <x-slot name="heading">Pengaturan Format Promosi</x-slot>
            <x-slot name="description">Pilih platform dan jumlah lowongan terbaru yang akan disusun otomatis.</x-slot>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                <div>
                    <label for="promo-channel" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500;">
                        Format Platform
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select id="promo-channel" wire:model.live="channel">
                            <option value="whatsapp">WhatsApp / Telegram (Format Rapi)</option>
                            <option value="instagram">Instagram Caption + Hashtag Jambi</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>

                <div>
                    <label for="promo-limit" style="display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500;">
                        Jumlah Lowongan Terbaru
                    </label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select id="promo-limit" wire:model.live="limit">
                            <option value="5">5 Lowongan Teratas</option>
                            <option value="10">10 Lowongan Teratas</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Teks Siap Bagikan</x-slot>
            <x-slot name="headerEnd">
                <x-filament::button
                    type="button"
                    size="sm"
                    icon="heroicon-o-clipboard-document"
                    @click="navigator.clipboard?.writeText($refs.promoBox.value); copied = true; setTimeout(() => copied = false, 2000)"
                >
                    <span x-show="!copied">Salin Teks Promosi</span>
                    <span x-show="copied" x-cloak>Tersalin!</span>
                </x-filament::button>
            </x-slot>

            <x-filament::input.wrapper>
                <textarea
                    id="promo-output"
                    x-ref="promoBox"
                    readonly
                    rows="18"
                    class="fi-input"
                    style="width: 100%; padding: 0.875rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.8125rem; line-height: 1.6; background: transparent; border: 0; resize: vertical;"
                >{{ $compiledText }}</textarea>
            </x-filament::input.wrapper>
        </x-filament::section>
    </div>
</x-filament-panels::page>
