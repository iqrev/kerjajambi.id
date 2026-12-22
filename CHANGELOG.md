# Changelog

Semua perubahan penting pada proyek KerjaJambi dicatat di file ini.

## [1.2.18] - 2026-12-22

### Ditambahkan
- Tabel sponsor menampilkan semua penempatan, termasuk slot yang belum memiliki sponsor.

## [1.2.17] - 2026-12-22

### Diubah
- Status sponsor dikelola dari tabel Sponsor dan Partner, tidak lagi dari Pengaturan Sistem.

## [1.2.16] - 2026-12-22

### Diubah
- Tema bawaan situs menggunakan mode terang dan tetap mengikuti pilihan tema yang disimpan pengunjung.

## [1.2.15] - 2026-12-22

### Diubah
- Tabel lowongan menampilkan waktu data ditambahkan dan diurutkan terbaru lebih dahulu secara bawaan.

## [1.2.14] - 2026-12-22

### Diperbaiki
- Importer JSON dapat membaca daftar lowongan langsung maupun yang dibungkus dalam properti `jobs`, `lowongan`, atau `data`.

## [1.2.13] - 2026-12-22

### Ditambahkan
- Admin menerima popup berisi catatan changelog satu kali saat pertama membuka panel di versi baru.

## [1.2.12] - 2026-12-22

### Diperbaiki
- Impor lowongan mencatat audit sebagai aksi kolektif pada model lowongan, sehingga tidak gagal saat tidak ada satu record model yang mewakili seluruh hasil impor.

## [1.2.11] - 2026-12-21

### Ditambahkan
- Impor lowongan menyediakan pratinjau sebelum penyimpanan, menolak lokasi luar Jambi, dan tidak lagi menebak lokasi yang tidak dikenal sebagai Pasar Jambi.

## [1.2.10] - 2026-12-21

### Diubah
- Production seeder mengganti seluruh lowongan dengan satu lowongan Internship IDX Jambi; data lama di-soft-delete dan riwayatnya tetap tersimpan.

## [1.2.9] - 2026-12-21

### Diperbaiki
- Lowongan seeder luar Jambi di-soft-delete agar URL detailnya tidak tetap terbuka setelah status kedaluwarsa.

## [1.2.8] - 2026-12-21

### Diperbaiki
- Production seeder mencari lowongan termasuk data soft delete agar update slug yang sama tidak mencoba insert duplikat dan memulihkan lowongan tersebut.

## [1.2.7] - 2026-12-21

### Diubah
- Seeder production menyinkronkan 67 lowongan valid dari data seed dan mengedaluwarsakan dua lowongan yang lokasi penempatannya di luar Provinsi Jambi.
- Sinkronisasi mempertahankan lowongan production yang tidak dikelola oleh daftar seed.

## [1.2.6] - 2026-12-21

### Diubah
- Pengunjung diarahkan ke halaman `/maintenance` khusus saat mode pemeliharaan aktif.
- Halaman maintenance berdiri sendiri tanpa navigasi dan footer situs.

## [1.2.5] - 2026-12-21

### Ditambahkan
- Toggle mode maintenance khusus admin. Mode ini menampilkan halaman pemeliharaan untuk pengunjung dan membiarkan panel admin serta webhook pembayaran tetap berjalan.

### Diubah
- Area iklan bagian bawah Beranda diperluas hingga maksimal 1600 x 200 px.

## [1.2.4] - 2026-12-21

### Ditambahkan
- Halaman admin Rail Iklan Beranda dengan panel kiri dan kanan terpisah untuk mengubah sponsor, banner, URL, jadwal, dan status tayang.

## [1.2.3] - 2026-12-21

### Ditambahkan
- Rail iklan sponsor kiri dan kanan pada Beranda, sticky saat digulir pada layar lebar mulai 1600 px.
- Pengaturan aktif dan nonaktif terpisah untuk masing-masing rail.

### Diubah
- Penempatan sponsor rail memakai ukuran rekomendasi 160 x 600 px.

## [1.2.2] - 2026-12-21

### Ditambahkan
- Pengelolaan partner di halaman Panduan Melamar melalui tabel Sponsor & Partner, termasuk kolom deskripsi, input logo dan banner, serta CTA kerja sama saat slot kosong.

### Diubah
- Halaman Panduan Melamar menampilkan maksimal satu partner aktif dari placement `career_info`.

## [1.2.1] - 2026-12-21

### Diubah
- Kualifikasi lowongan ditampilkan sebagai daftar poin berdasarkan baris input.
- Form admin dan form pemasangan lowongan memberi petunjuk untuk menulis satu kualifikasi per baris.

## [1.2.0] - 2026-12-21

### Ditambahkan
- Aksi massal untuk menyetujui dan menayangkan, atau menolak, lowongan yang masih menunggu review.

### Diubah
- Form lowongan admin dibagi menjadi tab Posisi & Lokasi, Kualifikasi, Gaji & Lamaran, dan Publikasi.
- Slug URL dibuat otomatis sehingga admin tidak perlu mengisinya manual.

## [1.1.9] - 2026-12-21

### Diperbaiki
- Menambahkan kolom hitungan tayangan artikel agar statistik dashboard admin tidak gagal memuat.
- Mencatat tayangan setiap kali artikel terbit dibuka.

## [1.1.8] - 2026-12-20

### Diperbaiki
- Seeder konten production membuat kategori yang dipakai lowongan lokal sebelum menyimpan lowongan.
- Pesan relasi yang tidak cocok menyebut jenis dan slug relasi yang hilang.

## [1.1.7] - 2026-12-20

### Ditambahkan
- Seeder production untuk 69 lowongan aktif, 54 perusahaan, dan lima sponsor beserta file logo perusahaan dan banner sponsor dari aset lokal.

## [1.1.6] - 2026-12-20

### Diubah
- Seeder membuat sponsor homepage saat dijalankan di production.
- Seeder admin production memakai kredensial dari environment server, bukan password contoh yang tertanam di kode.

## [1.1.5] - 2026-12-20

### Diubah
- Seeder lowongan dapat dijalankan di production agar data lowongan terverifikasi tersedia; data sponsor tetap tidak di-seed di production.
- Menghapus URL placeholder `.example.com` dari data perusahaan dan lowongan.

## [1.1.4] - 2026-12-20

### Diperbaiki
- Menyertakan hasil build Vite pada deployment Git agar Laravel menemukan manifest aset production.

## [1.1.3] - 2026-12-20

### Diperbaiki
- Menghentikan rewrite internal di document root agar request Laravel tidak berulang.

## [1.1.2] - 2026-12-20

### Ditambahkan
- File `.htaccess` pada document root untuk mengarahkan request ke Laravel `public/` dan menolak akses langsung ke `.env`, `.git`, direktori source, serta file konfigurasi.

## [1.1.1] - 2026-12-20

### Diubah
- Memperbarui alamat email kontak resmi default dari `halo@kerjajambi.com` menjadi `halo@kerjajambi.id` pada `SettingSeeder`, `SettingsPage`, `StaticPageController`, dan `.env.example`.

## [1.1.0] - 2026-12-20

### Ditambahkan
- Service `App\Services\Promo\EcosystemPromoService` untuk membangun tautan WebsiteJambi dengan parameter UTM (`utm_source=kerjajambi`, `utm_medium=internal_promo`, `utm_campaign=websitejambi_promo`, `utm_content={placement}`), tautan WhatsApp konsultasi tanpa membocorkan PII pengirim, serta penawaran dinamis sesuai status website perusahaan dan nominal order.
- Komponen Blade `resources/views/components/ecosystem-promo-card.blade.php` dengan varian `compact` dan `wide` untuk penempatan di halaman pasang loker, halaman sukses, halaman tracking, dan halaman Tentang Kami.
- Pengaturan admin baru pada `App\Filament\Pages\SettingsPage` dan `Database\Seeders\SettingSeeder`: `ecosystem_promo_enabled` dan `ecosystem_websitejambi_whatsapp`.
- Blok penawaran layanan WebsiteJambi dan catatan potongan invoice pada PDF invoice (`App\Services\Pdf\InvoicePdfService` dan `resources/views/pdf/invoice.blade.php`).
- Halaman admin `Changelog & Versi` (`App\Filament\Pages\ChangelogPage`) dan indikator `Versi Website` pada dashboard admin (`App\Filament\Widgets\OperationalInsightsStatsWidget`).
- Unit test `tests/Unit/Services/EcosystemPromoServiceTest.php` dan feature test `tests/Feature/Public/EcosystemPromoTest.php`.

### Diubah
- Halaman `/pasang-loker`, `/pasang-loker/sukses`, dan `/tracking/{code}` kini menampilkan blok promo kontekstual WebsiteJambi berbasis status `company->website` dan paket berbayar.
- Footer pada `resources/views/layouts/app.blade.php` dan halaman `/tentang-kami` (`resources/views/pages/about.blade.php`) kini menyertakan tautan atribusi serta penawaran jasa pembuatan website dengan parameter `utm_content=footer` dan `utm_content=about_page`.
