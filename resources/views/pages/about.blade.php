<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-12">
        <x-breadcrumb :items="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tentang Kami']]" />

        <div class="max-w-3xl space-y-6">
            <div>
                <h1 class="text-[28px] font-bold leading-tight text-ink md:text-4xl">Tentang KerjaJambi</h1>
                <p class="mt-3 text-base leading-relaxed text-[#475569]">
                    KerjaJambi hadir untuk merapikan informasi lowongan kerja di Kota Jambi dan area penyangga agar mudah dicari tanpa harus membuka poster satu per satu di media sosial.
                </p>
            </div>

            <section class="rounded-[12px] border border-border bg-white p-6 space-y-4">
                <h2 class="text-xl font-semibold text-ink">Mengapa KerjaJambi Dibangun</h2>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Selama ini informasi lowongan kerja di Jambi tersebar di berbagai akun Instagram, grup WhatsApp, dan papan pengumuman dengan format yang berbeda. Pencari kerja sering kesulitan menyaring posisi berdasarkan kecamatan, pendidikan, atau mengecek apakah lowongan masih aktif.
                </p>
                <p class="text-sm leading-relaxed text-[#475569]">
                    Di sisi lain, perusahaan dan pemilik usaha membutuhkan cara praktis untuk menayangkan lowongan yang rapi dan kredibel tanpa sistem HR yang rumit. KerjaJambi dikembangkan oleh PT Swarnatech Solutions Indonesia untuk menjawab kedua kebutuhan tersebut dalam satu direktori lokal yang ringan.
                </p>
            </section>

            <section class="rounded-[12px] border border-border bg-surface p-6 space-y-3">
                <h2 class="text-xl font-semibold text-ink">Prinsip Kurasi Kami</h2>
                <ul class="list-disc space-y-2 pl-5 text-sm leading-relaxed text-[#475569]">
                    <li>Setiap kiriman lowongan melalui proses peninjauan sebelum tayang di direktori publik.</li>
                    <li>Lowongan yang sudah melewati batas lamaran ditandai kedaluwarsa secara otomatis agar pelamar tidak membuang waktu.</li>
                    <li>KerjaJambi tidak memungut biaya apa pun dari pencari kerja untuk mengakses maupun melamar lowongan yang tayang.</li>
                </ul>
            </section>

            <x-ecosystem-promo-card placement="about_page" variant="wide" />
        </div>
    </div>
</x-layouts.app>
