<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Panduan Melamar']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Panduan Melamar Kerja</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    Langkah praktis menyiapkan berkas dan mengirim lamaran ke perusahaan maupun usaha di Provinsi Jambi agar lebih cepat ditindaklanjuti HRD.
                </p>
            </div>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">1. Siapkan CV dalam Format PDF Satu Kolom</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Pastikan nama lengkap, nomor WhatsApp aktif, domisili (kecamatan di Jambi), pendidikan terakhir, dan pengalaman kerja tertulis jelas di halaman pertama. Hindari grafik kemampuan yang membuat teks sulit dibaca.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">2. Tulis Pesan Pengantar yang Sopan dan Ringkas</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Saat melamar lewat WhatsApp atau email, jangan hanya mengirim file CV tanpa keterangan. Sebutkan nama, posisi yang dilamar, pengalaman singkat yang relevan, lalu lampirkan berkas lamaran dalam satu file PDF dengan nama file jelas.
                </p>
            </section>

            <section class="rounded-[12px] border border-[#FECACA] bg-[#FEF2F2] p-6 space-y-2">
                <h2 class="text-lg font-semibold text-[#991B1B]">3. Kenali Tanda Lowongan Penipuan</h2>
                <p class="text-sm leading-relaxed text-[#991B1B]">
                    Waspadai pihak yang meminta transfer uang dengan alasan biaya administrasi, seragam, tes kesehatan awal, atau pembelian tiket transportasi sebelum tanda tangan kontrak resmi. KerjaJambi tidak pernah memungut biaya pelamar.
                </p>
            </section>

            <x-sponsor-slot placement="career_info" />
        </div>
    </div>
</x-layouts.app>
