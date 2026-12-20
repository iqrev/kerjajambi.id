<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kebijakan Privasi']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Kebijakan Privasi dan Perlindungan Data</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    KerjaJambi mengelola data pribadi pengguna sesuai ketentuan Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP) di Indonesia.
                </p>
            </div>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">1. Penyimpanan Privat dan Retensi 24 Jam Dokumen CV</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Berkas CV yang diunggah maupun data manual yang diisi pada layanan AI CV Tailor disimpan di penyimpanan privat terisolasi dan tidak dapat diakses melalui tautan publik. Tautan unduhan hasil CV hanya berlaku melalui URL bertanda tangan digital (signed URL) selama {{ $retentionHours }} jam.
                </p>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Setelah masa retensi {{ $retentionHours }} jam berakhir, sistem menghapus berkas CV asli, berkas PDF hasil generasi, serta muatan isian riwayat pribadi secara otomatis. KerjaJambi juga tidak mencatat isi teks CV ke dalam log aplikasi.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">2. Data Pemrosesan AI dan Persetujuan Eksplisit</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Pengiriman data CV ke penyedia pemrosesan AI hanya dilakukan setelah pengguna memberikan persetujuan eksplisit pada kotak persetujuan UU PDP dan menyelesaikan pembayaran layanan yang sah.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">3. Data Transaksi dan Pelacakan Pengajuan</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Catatan transaksi pembayaran dan kode tracking disimpan sesuai kewajiban pencatatan administrasi dan akuntansi. Halaman pelacakan publik tidak menampilkan email, nomor WhatsApp, maupun nama pribadi pengirim lowongan.
                </p>
            </section>
        </div>
    </div>
</x-layouts.app>
