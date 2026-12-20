# KerjaJambi

Portal lowongan kerja lokal dan AI Career Assistant untuk wilayah Kota Jambi dan Provinsi Jambi, dikembangkan oleh PT Swarnatech Solutions Indonesia.

## Ringkasan Fitur

- **Direktori Lowongan Lokal (`/loker`):** Pencarian dan penyaringan lowongan berdasarkan kata kunci, kategori, kabupaten/kota, kecamatan, sistem kerja, serta batas gaji.
- **Employer Self-Service (`/pasang-loker` & `/tracking/{code}`):** Pengajuan lowongan mandiri dalam 5 langkah tanpa registrasi rumit, lengkap dengan tracking status, pembayaran terintegrasi, dan unduhan invoice PDF (`/tracking/{code}/invoice`). Seluruh kiriman masuk status `pending_review` dan melewati moderasi manusia.
- **AI Career Assistant (`/cek-cv` & Detail Loker):** Penyesuaian CV ATS (PDF/DOCX) dengan penyimpanan privat 24 jam (`private_cv`) dan unduhan bertanda tangan (`temporarySignedRoute`), serta generator pesan lamaran kerja.
- **Panel Admin & Moderasi (`/admin`):** Dibangun dengan Filament v4 dengan pemisahan hak akses `admin` dan `moderator`.
- **Manajemen Sponsor & Promosi Ekosistem:** Slot iklan terukur (impresi, klik, CTR) dan blok promosi kontekstual WebsiteJambi berbasis status website perusahaan dan paket order.
- **SEO & Blog Lokal (`/artikel`):** JSON-LD terstruktur, sitemap dinamis (`/sitemap.xml`), serta pengalihan 301 otomatis saat slug berubah.

## Stack Teknologi

- **Backend:** PHP 8.2+ (produksi Hostinger PHP 8.4), Laravel 12
- **Frontend:** Livewire 3, Alpine.js, Tailwind CSS v4, Lucide Icons (`mallardduck/blade-lucide-icons`)
- **Admin Panel:** Filament v4
- **Database, Queue, Cache, Session:** MySQL 8 / MariaDB (`QUEUE_CONNECTION=database`, tabel `queue_jobs`), SQLite in-memory untuk testing
- **PDF & Dokumen:** `barryvdh/laravel-dompdf`, `smalot/pdfparser`, PHP `ZipArchive`
- **Integrasi:** AI (`gemini`, `groq`, `claude`, `mock`) dan Payment (`midtrans`, `xendit`, `tripay`, `mock`)

## Instalasi Lokal

1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   git clone <repo-url> kerjajambi
   cd kerjajambi
   ```

2. Install dependensi PHP dan Node.js:
   ```bash
   composer install
   npm install
   ```

3. Salin file konfigurasi lingkungan dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Sesuaikan konfigurasi database, payment, dan AI di `.env`, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

5. Build aset frontend atau jalankan server pengembangan lokal:
   ```bash
   npm run build
   # atau untuk mode development lengkap (server, queue, logs, vite):
   composer dev
   ```

## Pengujian

Jalankan seluruh automated test dan build aset frontend sebelum deploy:

```bash
php artisan test
npm run build
```

## Catatan Deployment Shared Hosting (Hostinger)

Aplikasi dirancang berjalan tanpa Redis, Supervisor, Horizon, atau Node.js runtime di produksi:

- Build aset di lokal (`npm run build`) sebelum mengunggah perubahan ke server.
- Gunakan binary PHP 8.4 Hostinger untuk Composer dan Artisan:
  ```bash
  /opt/alt/php84/usr/bin/php /usr/local/bin/composer install --no-dev --optimize-autoloader
  ```
- Daftarkan 1 baris cron job setiap menit di hPanel/cPanel:
  ```bash
  * * * * * cd /path/to/kerjajambi && /opt/alt/php84/usr/bin/php artisan schedule:run >> /dev/null 2>&1
  ```
- Pemrosesan antrean berjalan otomatis melalui scheduler menggunakan `queue:work --stop-when-empty --max-time=50 --tries=3`.

## Dokumen Referensi Proyek

- [PRD.md](PRD.md): Kebutuhan produk, alur pengguna, keamanan, dan acceptance criteria.
- [DESIGN.md](DESIGN.md): Panduan design system, tipografi, palet warna, dan komponen UI.
- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md): Struktur folder, peta route, skema database, dan kontrak service layer.
- [AGENTS.md](AGENTS.md): Aturan pengembangan, keamanan, privasi (UU PDP), dan standar kualitas kode.
- [CHANGELOG.md](CHANGELOG.md): Catatan perubahan fitur dan pemeliharaan.
