<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tips Karier']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Tips Karier Lokal Jambi</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    Catatan ringkas untuk membantu pencari kerja di Jambi menonjolkan kesiapan kerja saat melamar posisi operasional, kafe, retail, admin, hingga bidang digital.
                </p>
            </div>

            <article class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Menulis Pengalaman untuk Lulusan Baru dan Pelamar Tanpa Pengalaman Formal</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Jika belum pernah bekerja tetap, cantumkan pengalaman magang, kerja paruh waktu, membantu usaha keluarga, atau kepanitiaan kampus. Jelaskan tugas nyatanya, misalnya mencatat kas harian, melayani pelanggan, atau mengelola stok barang.
                </p>
            </article>

            <article class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Kesiapan Lokasi dan Jam Shift di Kota Jambi</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Banyak usaha F&B dan retail di kawasan Telanaipura, Pasar Jambi, hingga Mendalo menerapkan jam kerja shift. Pastikan kecamatan domisili dan ketersediaan kendaraan atau waktu tempuh kamu sudah diperhitungkan sebelum mengirim lamaran.
                </p>
            </article>

            <article class="rounded-[12px] border border-border bg-white p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Persiapan Wawancara Singkat di Perusahaan dan Usaha Lokal</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Datang 10 menit lebih awal, pahami produk atau layanan usaha yang dilamar, dan siapkan jawaban singkat tentang ketersediaan hari kerja serta kesediaan belajar tugas baru.
                </p>
            </article>
        </div>
    </div>
</x-layouts.app>
