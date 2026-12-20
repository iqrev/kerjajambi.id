<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use Illuminate\Database\Seeder;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'F&B / Kafe',
                'slug' => 'fnb-kafe',
                'icon' => 'coffee',
                'sort_order' => 1,
                'seo_title' => 'Lowongan Kerja F&B dan Kafe di Jambi Terbaru',
                'seo_description' => 'Temukan lowongan kerja barista, kasir, cook, dan kru kafe atau restoran terbaru di Kota Jambi.',
                'intro_content' => 'Daftar lowongan kerja bidang kuliner, kedai kopi, restoran, dan katering di Kota Jambi serta kawasan Mendalo. Setiap lowongan memuat syarat dan kontak lamaran langsung tanpa biaya administrasi.',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'icon' => 'file-text',
                'sort_order' => 2,
                'seo_title' => 'Lowongan Kerja Admin Jambi Terbaru',
                'seo_description' => 'Info loker admin kantor, admin toko, dan administrasi keuangan terbaru di Jambi.',
                'intro_content' => 'Kumpulan lowongan staf administrasi, admin toko, kasir kantor, dan operasional untuk lulusan SMA/SMK hingga sarjana di Kota Jambi.',
            ],
            [
                'name' => 'Retail',
                'slug' => 'retail',
                'icon' => 'shopping-bag',
                'sort_order' => 3,
                'seo_title' => 'Lowongan Kerja Retail dan Toko di Jambi',
                'seo_description' => 'Peluang kerja pramuniaga, SPB, SPG, dan kepala toko retail di Kota Jambi.',
                'intro_content' => 'Informasi lowongan kerja sektor retail, minimarket, butik, dan pusat perbelanjaan di kawasan Pasar Jambi, Jelutung, hingga Jambi Selatan.',
            ],
            [
                'name' => 'Gudang / Kurir',
                'slug' => 'gudang-kurir',
                'icon' => 'truck',
                'sort_order' => 4,
                'seo_title' => 'Lowongan Kerja Gudang, Driver, dan Kurir di Jambi',
                'seo_description' => 'Cari lowongan staf gudang, helper, kurir paket, dan driver logistik di Kota Jambi.',
                'intro_content' => 'Lowongan pekerjaan di bidang pergudangan, sortir paket, pengiriman barang, dan operasional armada di Kota Jambi dan area penyangga.',
            ],
            [
                'name' => 'Kreatif / Konten',
                'slug' => 'kreatif-konten',
                'icon' => 'camera',
                'sort_order' => 5,
                'seo_title' => 'Lowongan Kerja Kreatif, Desain, dan Konten di Jambi',
                'seo_description' => 'Daftar lowongan desainer grafis, admin media sosial, editor video, dan kreator konten di Jambi.',
                'intro_content' => 'Peluang karier bidang desain grafis, pengelolaan media sosial, produksi video, dan pemasaran digital bersama perusahaan maupun usaha lokal Jambi.',
            ],
            [
                'name' => 'Magang',
                'slug' => 'magang',
                'icon' => 'graduation-cap',
                'sort_order' => 6,
                'seo_title' => 'Lowongan Magang Mahasiswa dan Fresh Graduate Jambi',
                'seo_description' => 'Info program magang dan internship untuk mahasiswa serta lulusan baru di Kota Jambi.',
                'intro_content' => 'Kesempatan magang bagi mahasiswa di Telanaipura, Mendalo, dan seluruh Kota Jambi untuk membangun pengalaman kerja nyata sebelum lulus.',
            ],
            [
                'name' => 'Part-Time',
                'slug' => 'part-time',
                'icon' => 'clock',
                'sort_order' => 7,
                'seo_title' => 'Lowongan Kerja Part-Time di Jambi Terbaru',
                'seo_description' => 'Temukan pekerjaan paruh waktu dengan jadwal fleksibel di Kota Jambi.',
                'intro_content' => 'Pilihan pekerjaan paruh waktu dan shift fleksibel di Kota Jambi untuk mahasiswa atau pekerja yang mencari tambahan penghasilan.',
            ],
            [
                'name' => 'IT / Teknologi',
                'slug' => 'it-teknologi',
                'icon' => 'laptop',
                'sort_order' => 8,
                'seo_title' => 'Lowongan Kerja IT dan Teknologi di Jambi',
                'seo_description' => 'Lowongan IT support, web developer, teknisi jaringan, dan staf sistem informasi di Jambi.',
                'intro_content' => 'Lowongan bidang teknologi informasi di Jambi, mulai dari IT support, teknisi jaringan, hingga pengembang web dan aplikasi.',
            ],
        ];

        foreach ($categories as $category) {
            JobCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'seo_title' => $category['seo_title'],
                    'seo_description' => $category['seo_description'],
                    'intro_content' => $category['intro_content'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
