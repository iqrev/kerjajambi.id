<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Pasang Loker']]" />

        <div class="mb-6 max-w-3xl">
            <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Pasang Lowongan Kerja di Jambi</h1>
            <p class="mt-2 text-sm leading-relaxed text-[#475569] md:text-base">
                Ajukan lowongan usaha atau perusahaan kamu melalui 5 langkah ringkas. Setiap pengajuan melewati moderasi terlebih dahulu sebelum tayang.
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start">
            <div>
                @livewire('employer.employer-job-form')
            </div>

            <aside class="space-y-4">
                @php
                    $adminWaDigits = preg_replace('/[^0-9]/', '', (string) \App\Models\Setting::getValue('contact_whatsapp', '6281270001234'));
                    $adminWaUrl = 'https://wa.me/'.$adminWaDigits.'?text='.rawurlencode('Halo Admin KerjaJambi, saya ingin mengirim info lowongan kerja untuk ditayangkan.');
                @endphp

                <div class="rounded-[12px] border border-border bg-white p-5">
                    <h2 class="text-base font-semibold text-ink">Lebih Praktis Lewat WhatsApp?</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#475569]">
                        Kirim poster atau detail lowongan langsung ke WhatsApp Admin KerjaJambi untuk konsultasi dan dibantu input.
                    </p>
                    <a
                        href="{{ $adminWaUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-3 inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[8px] border border-border bg-surface px-4 text-sm font-semibold text-ink transition-colors duration-150 hover:border-primary/40"
                    >
                        <x-lucide-message-circle class="h-4 w-4 text-success" aria-hidden="true" />
                        <span>Chat Admin via WhatsApp</span>
                    </a>
                </div>

                <div class="rounded-[12px] border border-border bg-surface p-5">
                    <h2 class="text-base font-semibold text-ink">Alur Publikasi Lowongan</h2>
                    <ol class="mt-3 list-decimal space-y-2 pl-4 text-sm text-[#475569]">
                        <li>Isi detail perusahaan, lowongan, dan pilih paket.</li>
                        <li>Terima kode tracking unik dan invoice PDF.</li>
                        <li>Selesaikan pembayaran paket.</li>
                        <li>Tim KerjaJambi melakukan verifikasi dan mempublikasikan lowongan.</li>
                    </ol>
                </div>

                <x-ecosystem-promo-card placement="employer_create" variant="compact" />
            </aside>
        </div>
    </div>
</x-layouts.app>
