<x-layouts.app :seo="$seo">
    @php
        $faqs = [
            [
                'q' => 'Apakah melamar kerja di KerjaJambi dipungut biaya?',
                'a' => 'Tidak. Pencari kerja dapat melihat seluruh lowongan dan langsung menghubungi perusahaan melalui kontak resmi secara gratis. KerjaJambi tidak pernah memungut biaya apa pun dari pelamar.',
            ],
            [
                'q' => 'Bagaimana cara melamar lowongan yang tampil di KerjaJambi?',
                'a' => 'Buka halaman detail lowongan yang kamu minati, baca deskripsi dan persyaratannya, lalu klik tombol Lamar Sekarang. Kamu akan diarahkan langsung ke WhatsApp, email, atau tautan rekrutmen resmi milik perusahaan terkait.',
            ],
            [
                'q' => 'Apakah lowongan yang tayang sudah diperiksa terlebih dahulu?',
                'a' => 'Ya. Setiap lowongan yang dikirim melalui formulir Pasang Loker maupun input kurasi harus melewati peninjauan admin sebelum tayang, termasuk pengecekan kejelasan identitas usaha, lokasi di Jambi, dan kontak resmi.',
            ],
            [
                'q' => 'Bagaimana cara mengetahui lowongan masih aktif atau sudah tutup?',
                'a' => 'Lowongan yang sudah melewati batas akhir lamaran akan otomatis ditandai kedaluwarsa dan tombol lamarnya dinonaktifkan agar pencari kerja tidak mengirim lamaran ke lowongan yang sudah tutup.',
            ],
            [
                'q' => 'Bagaimana cara perusahaan atau pemilik usaha memasang lowongan?',
                'a' => 'Klik tombol Pasang Loker di bagian kanan atas halaman, isi detail posisi, lokasi kabupaten/kota hingga kecamatan, kualifikasi, dan kontak pelamar. Setelah dikirim, tim admin akan meninjau sebelum lowongan ditayangkan.',
            ],
            [
                'q' => 'Apa yang harus dilakukan jika menemukan lowongan mencurigakan atau penipuan?',
                'a' => 'Klik tombol Laporkan Loker pada halaman detail lowongan tersebut atau hubungi kami melalui halaman Kontak Resmi. Waspadai pihak yang meminta transfer biaya administrasi, seragam, atau transportasi di awal.',
            ],
        ];

        $faqJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ], $faqs),
        ];
    @endphp

    @push('jsonld')
        <script type="application/ld+json">{!! json_encode($faqJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @endpush

    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'FAQ']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Pertanyaan Umum (FAQ)</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    Jawaban singkat seputar cara mencari kerja, melamar lowongan, keamanan pelamar, dan pemasangan lowongan di KerjaJambi.
                </p>
            </div>

            <div class="space-y-3">
                @foreach ($faqs as $index => $item)
                    <details
                        class="group rounded-[12px] border border-border bg-white p-5 transition-colors duration-150 open:border-primary/40"
                        @if ($index === 0) open @endif
                    >
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-ink">
                            <span>{{ $item['q'] }}</span>
                            <x-lucide-chevron-down class="h-5 w-5 shrink-0 text-muted transition-transform duration-150 group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <p class="mt-3 border-t border-border pt-3 text-sm leading-relaxed text-[#475569]">
                            {{ $item['a'] }}
                        </p>
                    </details>
                @endforeach
            </div>

            <section class="rounded-[12px] border border-border bg-surface p-6">
                <h2 class="text-lg font-semibold text-ink">Masih ada pertanyaan lain?</h2>
                <p class="mt-1.5 text-sm text-[#475569]">
                    Hubungi tim KerjaJambi melalui halaman <a href="{{ route('pages.contact') }}" class="font-medium text-primary hover:underline">Kontak Resmi</a> untuk bantuan lebih lanjut.
                </p>
            </section>
        </div>
    </div>
</x-layouts.app>
