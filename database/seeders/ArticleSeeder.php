<?php

namespace Database\Seeders;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'cara-membuat-kartu-kuning-ak1-jambi',
                'title' => 'Cara Membuat Kartu Kuning (AK1) untuk Melamar Kerja di Provinsi Jambi',
                'category' => ArticleCategory::InfoJambi,
                'excerpt' => 'Panduan syarat dokumen dan alur pengurusan Kartu Pencari Kerja (AK1) di Dinas Tenaga Kerja kabupaten/kota se-Provinsi Jambi.',
                'seo_title' => 'Cara Membuat Kartu Kuning (AK1) di Jambi Terbaru | KerjaJambi',
                'seo_description' => 'Syarat dokumen dan langkah mengurus Kartu Kuning AK1 di Dinas Tenaga Kerja Kota Jambi dan kabupaten lainnya untuk melamar kerja.',
                'content' => "Kartu Pencari Kerja atau Kartu Kuning (AK1) sering menjadi salah satu dokumen pelengkap saat melamar ke perusahaan maupun instansi di Provinsi Jambi.\n\nDokumen yang perlu disiapkan meliputi fotokopi KTP domisili setempat, fotokopi ijazah terakhir yang telah dilegalisir, pas foto ukuran 3x4 berlatar belakang merah atau biru, serta sertifikat keahlian bila ada.\n\nPengurusan AK1 bisa diawali dengan mendaftar di portal SIAPkerja Kemnaker, lalu membawa berkas fisik ke kantor Dinas Tenaga Kerja di Kota Jambi, Muaro Jambi, Batanghari, Bungo, atau kabupaten domisili masing-masing untuk verifikasi dan pencetakan kartu tanpa biaya.",
            ],
            [
                'slug' => 'panduan-mengurus-skck-lamaran-kerja-jambi',
                'title' => 'Panduan Mengurus SKCK untuk Persyaratan Lamaran Kerja di Jambi',
                'category' => ArticleCategory::PanduanMelamar,
                'excerpt' => 'Ringkasan syarat berkas, pendaftaran online melalui aplikasi resmi Polri, dan estimasi waktu pengurusan SKCK baru maupun perpanjangan.',
                'seo_title' => 'Syarat dan Cara Mengurus SKCK Kerja di Jambi | KerjaJambi',
                'seo_description' => 'Panduan praktis menyiapkan berkas dan mendaftar SKCK untuk melamar pekerjaan di perusahaan di Provinsi Jambi.',
                'content' => "Surat Keterangan Catatan Kepolisian (SKCK) kerap diminta perusahaan pada tahap seleksi akhir atau setelah kandidat dinyatakan lolos wawancara.\n\nSebelum datang ke Polres atau Polsek sesuai domisili KTP di Jambi, siapkan fotokopi KTP, fotokopi Kartu Keluarga, fotokopi akta kelahiran, pas foto latar merah ukuran 4x6, serta bukti kepesertaan JKN/BPJS aktif.\n\nUntuk mempercepat antrean, pelamar dianjurkan mengisi formulir pendaftaran lebih dulu lewat aplikasi resmi Polri Super App dan membawa kode registrasi beserta berkas asli ke loket pelayanan SKCK.",
            ],
            [
                'slug' => 'tips-lolos-wawancara-kerja-perusahaan-jambi',
                'title' => 'Tips Lolos Wawancara Kerja di Perusahaan dan Usaha Lokal Jambi',
                'category' => ArticleCategory::TipsKarier,
                'excerpt' => 'Persiapan praktis sebelum datang wawancara langsung, mulai dari memahami profil usaha hingga menjawab pertanyaan seputar jam kerja.',
                'seo_title' => 'Tips Lolos Wawancara Kerja di Jambi | KerjaJambi',
                'seo_description' => 'Cara mempersiapkan diri menghadapi wawancara kerja langsung di perusahaan maupun toko dan usaha di Provinsi Jambi.',
                'content' => "Banyak perusahaan di Jambi mengutamakan kesiapan kerja, kejujuran, serta kesesuaian domisili pelamar dengan lokasi penempatan.\n\nPastikan kamu datang 10 sampai 15 menit lebih awal, mengenakan pakaian rapi dan sopan, serta membaca ulang deskripsi posisi yang dilamar sebelum masuk ruangan wawancara.\n\nSaat ditanya soal pengalaman, jelaskan tugas nyata yang pernah kamu kerjakan dengan singkat dan jujur, misalnya mengelola stok gudang, melayani transaksi kasir, atau menyusun laporan harian.",
            ],
        ];

        foreach ($articles as $item) {
            Article::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'seo_title' => $item['seo_title'],
                    'seo_description' => $item['seo_description'],
                    'status' => ArticleStatus::Published,
                    'published_at' => now()->subDays(2),
                ]
            );
        }
    }
}
