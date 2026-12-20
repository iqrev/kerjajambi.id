<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kontak']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Kontak Resmi KerjaJambi</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    Hubungi tim KerjaJambi untuk konfirmasi pengajuan lowongan, pelaporan iklan bermasalah, kerja sama sponsor, atau kendala layanan CV Tailor.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-[12px] border border-border bg-white p-5">
                    <div class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-lucide-mail class="h-4 w-4 text-primary" aria-hidden="true" />
                        <span>Email Resmi</span>
                    </div>
                    <p class="mt-2 text-sm text-[#475569]">
                        <a href="mailto:{{ $contactEmail }}" class="font-medium text-primary hover:underline">{{ $contactEmail }}</a>
                    </p>
                </div>

                <div class="rounded-[12px] border border-border bg-white p-5">
                    <div class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-lucide-phone class="h-4 w-4 text-primary" aria-hidden="true" />
                        <span>WhatsApp Layanan</span>
                    </div>
                    <p class="mt-2 text-sm text-[#475569]">
                        <a
                            href="https://wa.me/{{ preg_replace('/\D+/', '', $contactWhatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-primary hover:underline"
                        >
                            +{{ preg_replace('/\D+/', '', $contactWhatsapp) }}
                        </a>
                    </p>
                </div>
            </div>

            <div class="rounded-[12px] border border-border bg-surface p-5 text-sm text-[#475569]">
                <p class="font-semibold text-ink">Pengelola Platform</p>
                <p class="mt-1">PT Swarnatech Solutions Indonesia, {{ $contactAddress }}.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
