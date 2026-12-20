<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Sesuaikan CV ATS'],
        ]" />

        <div class="max-w-3xl">
            <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">
                Sesuaikan CV ke Format ATS Satu Kolom
            </h1>
            <p class="mt-2 text-base leading-relaxed text-[#475569]">
                Lihat pratinjau CV ATS kamu secara langsung dengan watermark di sisi kanan. Bayar hanya ketika kamu siap mengunduh file PDF bersih tanpa watermark.
            </p>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="flex items-center gap-2.5 rounded-[10px] border border-border bg-surface px-4 py-3 text-sm text-[#334155]">
                <x-lucide-shield-check class="h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                <span>Anti-halusinasi (berbasis fakta)</span>
            </div>
            <div class="flex items-center gap-2.5 rounded-[10px] border border-border bg-surface px-4 py-3 text-sm text-[#334155]">
                <x-lucide-lock class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                <span>Penyimpanan privat 24 jam (UU PDP)</span>
            </div>
            <div class="flex items-center gap-2.5 rounded-[10px] border border-border bg-surface px-4 py-3 text-sm text-[#334155]">
                <x-lucide-download class="h-4 w-4 shrink-0 text-primary" aria-hidden="true" />
                <span>Unduh PDF bersih setelah bayar</span>
            </div>
        </div>

        @if ($selectedJob)
            <div class="mt-5 rounded-[10px] border border-primary/30 bg-[#EFF6FF] p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-primary">Lowongan Sasaran Terpilih</p>
                <p class="mt-1 text-base font-semibold text-ink">
                    {{ $selectedJob->title }}
                </p>
                <p class="text-sm text-[#475569]">
                    {{ $selectedJob->company?->name ?? 'Perusahaan Jambi' }} ({{ $selectedJob->shortLocation() }})
                </p>
            </div>
        @endif

        <div class="mt-6">
            <livewire:career.cv-tailor-form :selected-job="$selectedJob" />
        </div>
    </div>
</x-layouts.app>
