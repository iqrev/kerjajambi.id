<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Sesuaikan CV ATS', 'url' => route('career.cv')],
            ['label' => $cv->tracking_code],
        ]" />

        <div class="mx-auto max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-3xl">
                    Status Pemrosesan CV ATS
                </h1>
                <p class="mt-2 text-sm text-[#475569]">
                    Pantau status pembayaran dan unduh hasil CV PDF 1 kolom dalam batas waktu 24 jam.
                </p>
            </div>

            <livewire:career.cv-status-tracker :tracking-code="$cv->tracking_code" />
        </div>
    </div>
</x-layouts.app>
