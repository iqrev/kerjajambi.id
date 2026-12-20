<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Syarat dan Ketentuan']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Syarat dan Ketentuan Layanan</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    Dengan mengakses dan menggunakan layanan KerjaJambi, pengguna setuju untuk mematuhi aturan penggunaan di bawah ini.
                </p>
            </div>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Ketentuan Bagi Pencari Kerja</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Seluruh informasi lowongan kerja di KerjaJambi dapat diakses secara gratis. Pelamar bertanggung jawab memeriksa kembali kesesuaian kontak resmi perusahaan dan wajib menolak permintaan biaya seleksi dalam bentuk apa pun.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Ketentuan Bagi Perusahaan Pengirim Lowongan</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Setiap kiriman lowongan melalui form pasang loker akan masuk antrean moderasi terlebih dahulu sebelum tayang. Pembayaran paket pemasangan tidak meniadakan hak tim moderasi untuk menolak lowongan yang melanggar hukum, menyesatkan, atau terindikasi penipuan.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Batasan Layanan AI Career Assistant</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Bantuan penyusunan pesan lamaran dan penyesuaian CV bersifat pendampingan penyusunan dokumen berdasarkan fakta yang diberikan pengguna, bukan jaminan diterima bekerja pada perusahaan tertentu.
                </p>
            </section>
        </div>
    </div>
</x-layouts.app>
