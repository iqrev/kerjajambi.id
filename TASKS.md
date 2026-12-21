# Task Board & Orchestrator Runbook: KerjaJambi (MVP v2.0)

Dokumen ini menjadi kontrak kerja antara **Orchestrator (Gemini 4 Neon)** dan **Executor (Gemini 4 Carbon)** untuk membangun MVP KerjaJambi berdasarkan [PRD.md](./PRD.md).

**Root Project:** `/Users/iqbalrevianda/Development/swarnatech/kerjajambi`
**Stack Terkunci:** Laravel 12, PHP 8.2+ (Lokal 8.3 / Hostinger 8.4), Livewire 3, Alpine.js, Tailwind CSS v4, Filament v4 (`^4.0`), MySQL 8 / MariaDB, Laravel Database Queue, DomPDF.

---

## Protokol Kerja Orchestrator -> Carbon

1. **Eksekusi per Gelombang (Wave):** Orchestrator menugaskan task berdasarkan dependensi. Task bertanda `Paralel: Ya` di gelombang yang sama bisa dikerjakan bersamaan pada area file terpisah.
2. **Aturan Wajib di Setiap Task:**
   - Dilarang memakai Redis, Supervisor, Horizon, atau proses background permanen.
   - Tabel queue Laravel wajib `queue_jobs` agar tidak bentrok dengan tabel `jobs` milik lowongan kerja.
   - Jangan pernah memublikasikan hasil AI Smart Ingest atau kiriman Employer secara otomatis (selalu masuk `pending_review`).
   - Jangan pernah menyimpan file CV di disk `public`, jangan menaruh isi CV di log, dan jangan menjalankan AI CV Tailor sebelum status pembayaran `paid` terverifikasi lewat webhook.
   - Dilarang memakai gradient background, glassmorphism, emoji sebagai ikon UI, atau animasi dekoratif berlebihan (PRD Section 7.7).
   - Semua copy UI berbahasa Indonesia natural tanpa karakter em dash atau en dash.
3. **Gate Verifikasi Orchestrator:** Sebelum gelombang berikutnya dibuka, Orchestrator memeriksa hasil perubahan file, menjalankan perintah verifikasi tiap task, dan menandai status selesai hanya setelah seluruh tes lulus.

---

## Wave 1: Fondasi, Skema Database, Admin Panel & Design System

### `T1.1` Bootstrap Laravel 12 & Konfigurasi Shared Hosting
- **Dependensi:** Tidak ada
- **Paralel:** Tidak (pembuka proyek)
- **Target File & Ruang Lingkup:**
  - Inisialisasi proyek Laravel 12 di `/Users/iqbalrevianda/Development/swarnatech/kerjajambi` (pertahankan `PRD.md` dan `TASKS.md`).
  - Pasang dependency Composer: `livewire/livewire`, `filament/filament:^4.0`, `barryvdh/laravel-dompdf`, `smalot/pdfparser`, dan paket Blade Lucide Icons yang kompatibel Laravel 12.
  - Konfigurasi `config/queue.php` (`table => 'queue_jobs'`, `batches => 'queue_job_batches'`), `config/filesystems.php` (disk `private_cv` mengarah ke `storage/app/private/cv`), `config/app.php` (`timezone => 'Asia/Jakarta'`, `locale => 'id'`).
  - Siapkan `.env.example` lengkap sesuai PRD Section 16 (`QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, AI & Payment keys, `CV_PRICE`, `CV_DOWNLOAD_EXPIRY`).
  - Buat `DESIGN.md` di root proyek merangkum token desain PRD Section 7 (palet `#2563EB` / `#0F172A` / `#F8FAFC`, Inter, spacing 4px, larangan UI Section 7.7, dial `ENERGY 1 / RHYTHM 2 / MOTION 1`).
- **Verifikasi Selesai:**
  - `php artisan about` menampilkan Laravel 12 + PHP 8.3 tanpa error.
  - `npm run build` selesai bersih dan `composer.lock` serta `package-lock.json` terbentuk.

### `T1.2` Skema Database Lengkap, Enums, Models & Factories
- **Dependensi:** `T1.1`
- **Paralel:** Tidak (fondasi skema untuk seluruh modul)
- **Target File & Ruang Lingkup:**
  - Migrations infrastruktur: `queue_jobs`, `queue_job_batches`, `failed_jobs`, `cache`, `cache_locks`, `sessions`.
  - Migrations 13 tabel inti PRD: `users` (+`role`, `is_active`), `districts`, `job_categories` (+kolom SEO), `companies`, `jobs` (+`featured_until`, `views_count`, `apply_instructions`, `rejection_reason`, soft deletes, index komposit pencarian & `source_hash`), `packages` (+`slug`, `priority_level`, `social_promo`), `employer_orders` (+`invoice_number`, `admin_notes`, `paid_at`), `payments` (+`idempotency_key`), `cv_generations` (+`tracking_code`, `input_mode`, `manual_input_payload`, `ai_provider`, `error_message`, `processed_at`), `job_reports` (+`reporter_ip_hash`), `sponsors`, `ai_ingestions` (+`duplicate_job_id`, `scam_risk_level`, `created_job_id`), `audit_logs`.
  - Migrations 4 tabel pendukung: `settings`, `job_events`, `search_logs`, `ai_usage_logs`.
  - Buat PHP Enums di `app/Enums/` dan seluruh Eloquent Models di `app/Models/` lengkap dengan relasi, scopes (`active()`, `featured()`, `expired()`), cast `encrypted:array` untuk `manual_input_payload`, serta Factories di `database/factories/`.
- **Verifikasi Selesai:**
  - `php artisan migrate:fresh` berjalan mulus di MySQL lokal maupun SQLite testing.

### `T1.3` Seeders Data Wilayah Jambi, Kategori, Paket & Pengaturan Default
- **Dependensi:** `T1.2`
- **Paralel:** Ya (bersama `T1.4` dan `T1.5`)
- **Target File & Ruang Lingkup:**
  - `DistrictSeeder`: 11 kecamatan Kota Jambi (Alam Barajo, Danau Sipin, Danau Teluk, Jambi Selatan, Jambi Timur, Jelutung, Kota Baru, Paal Merah, Pasar Jambi, Pelayangan, Telanaipura) + 4 area penyangga (Mendalo / Jambi Luar Kota, Kasang / Kumpeh Ulu, Sungai Gelam, Mestong).
  - `JobCategorySeeder`: 8 kategori utama PRD (F&B / Kafe, Admin, Retail, Gudang / Kurir, Kreatif / Konten, Magang, Part-Time, IT / Teknologi) + deskripsi SEO lokal.
  - `PackageSeeder`: Basic (Rp50.000, 30 hari, non-featured), Premium (Rp70.000, 30 hari, featured), Pro (Rp150.000, 30 hari, featured + prioritas tertinggi).
  - `SettingSeeder`: `cv_price=15000`, `cv_download_expiry=24`, meta SEO global, konfigurasi partner ekosistem.
  - `AdminUserSeeder` (akun admin & moderator untuk dev) dan `DemoDataSeeder` (perusahaan lokal + lowongan aktif, featured, verified, dan expired untuk uji lokal).
- **Verifikasi Selesai:**
  - `php artisan migrate:fresh --seed` berhasil tanpa duplikasi dan seluruh data master terisi.

### `T1.4` Panel Filament v4, Otorisasi Admin vs Moderator & AuditLogService
- **Dependensi:** `T1.2`
- **Paralel:** Ya (bersama `T1.3` dan `T1.5`)
- **Target File & Ruang Lingkup:**
  - Konfigurasi Filament v4 panel `/admin` dengan guard `is_active` dan `canAccessPanel()` di `User`.
  - Bangun `app/Services/Audit/AuditLogService.php` untuk mencatat `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, dan `ip_address`.
  - Buat Policies (`app/Policies/`) membedakan `admin` (akses penuh) dan `moderator` (hanya lowongan, laporan, baca perusahaan; ditolak untuk Payment, Package, Settings, dan User Management).
- **Verifikasi Selesai:**
  - Feature test memastikan `/admin/login` dapat diakses, admin masuk penuh, dan moderator mendapat 403 di resource terlarang.

### `T1.5` Design System Tailwind v4, Layout Publik & 6 Halaman Statis
- **Dependensi:** `T1.1`
- **Paralel:** Ya (bersama `T1.3` dan `T1.4`)
- **Target File & Ruang Lingkup:**
  - Konfigurasi token desain di `resources/css/app.css` sesuai `DESIGN.md` (warna, font Inter, radius 8px/10-12px, tinggi input/button 44px, focus ring aksesibel).
  - Layout `resources/views/layouts/app.blade.php` (max-width 1200px, navigasi 4 menu utama + tombol Pasang Loker + mobile drawer yang dapat ditutup dengan tombol Escape, footer bersih).
  - Komponen reusable di `resources/views/components/`: `job-card`, `badge` (hanya Verified, Featured, Urgent, Expired, Pending), `empty-state`, `loading-state`, `error-state`, `breadcrumb`, `modal`.
  - 6 halaman statis + routes & controller: `/tentang-kami`, `/panduan-melamar`, `/tips-karier`, `/kebijakan-privasi` (memuat retensi data CV & UU PDP), `/syarat-ketentuan`, `/kontak`.
- **Verifikasi Selesai:**
  - `npm run build` bersih, seluruh 6 route statis merespons HTTP 200, tidak ada overflow horizontal di lebar 375px.

---

## Wave 2: Direktori Lowongan, Pencarian, Detail, Pelaporan & SEO

### `T2.1` Homepage (`/`) & Direktori Pencarian Lowongan (`/loker`, `/loker/kategori/{slug}`)
- **Dependensi:** `T1.3`, `T1.5`
- **Paralel:** Tidak (fondasi tampilan publik utama)
- **Target File & Ruang Lingkup:**
  - `HomeController` & `resources/views/home.blade.php` mengikuti urutan PRD 8.1: Header, Hero fokus search bar (kata kunci + kecamatan), 8 Quick Categories, Featured Jobs, Latest Jobs, Local Career Info, 1 slot Sponsor, Footer.
  - `JobListingController` & view `/loker`: dukung kombinasi 7 query param (`q`, `district`, `category`, `education`, `job_type`, `salary_disclosed`, `sort`), default urutan (`is_featured DESC`, `is_verified DESC`, `published_at DESC`), pagination 15/halaman dengan `withQueryString()`, eager loading (`company`, `category`, `district`), sidebar filter desktop + drawer mobile.
  - Wajib bekerja penuh tanpa JavaScript via form GET standar; empty state "Belum ada lowongan yang sesuai dengan pencarianmu." dengan tombol "Hapus Filter".
  - Route `/loker/kategori/{slug}` dengan deskripsi lokal bernilai SEO.
  - Catat query pencarian dan filter ke `search_logs` lewat `AnalyticsService`.
- **Verifikasi Selesai:**
  - Feature test kombinasi filter, pagination mempertahankan query string, hanya menampilkan status `published` yang belum kedaluwarsa.

### `T2.2` Halaman Detail Lowongan (`/loker/{slug}`), Pelacakan Klik & Penanganan Kedaluwarsa
- **Dependensi:** `T2.1`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - `JobDetailController` & `resources/views/jobs/show.blade.php` memuat blok A sampai F (Header, Info Loker, Deskripsi/Tanggung Jawab/Kualifikasi, Info Perusahaan, Sumber & Verifikasi, Anti-Scam Notice wajib).
  - Jangan menampilkan gaji jika `salary_disclosed = false` atau nilainya kosong.
  - Endpoint `ApplyRedirectController` (`/loker/{slug}/lamar`) mencatat `job_events` per kanal (`whatsapp`, `email`, `external_url`), menambah `apply_clicks`, lalu mengalihkan secara aman (validasi skema URL).
  - Sticky application bar hanya di mobile dengan prioritas CTA: 1. Lamar Sekarang, 2. Buat Pesan Lamaran, 3. Sesuaikan CV, sekunder Laporkan Loker.
  - Penanganan lowongan `expired`: tetap HTTP 200, tampilkan badge Kedaluwarsa, nonaktifkan CTA utama, tampilkan info penutupan dan 3 lowongan alternatif aktif.
- **Verifikasi Selesai:**
  - Feature test detail lowongan aktif vs expired, click counter bertambah, lowongan expired menolak redirect lamaran.

### `T2.3` Pelaporan Lowongan (FR-09) & Scheduler Kedaluwarsa (FR-10)
- **Dependensi:** `T2.2`
- **Paralel:** Ya (bersama `T2.4`)
- **Target File & Ruang Lingkup:**
  - Komponen Livewire `App\Livewire\Jobs\JobReportModal` dengan 6 kategori laporan PRD, keterangan, kontak opsional, honeypot, dan rate limit per IP berbasis cache DB. Laporan tidak pernah menghapus lowongan otomatis.
  - `JobExpiryService` + Artisan commands `jobs:expire` dan `jobs:expire-featured` yang mengubah status expired, mematikan `is_featured` yang lewat `featured_until`, dan mempertahankan URL publik. Daftarkan harian di `routes/console.php`.
- **Verifikasi Selesai:**
  - Feature test submit laporan, batas rate limit, serta unit/feature test `jobs:expire` dan `jobs:expire-featured`.

### `T2.4` Technical SEO, Google `JobPosting` JSON-LD, Sitemap & Robots
- **Dependensi:** `T2.2`
- **Paralel:** Ya (bersama `T2.3`)
- **Target File & Ruang Lingkup:**
  - `app/Services/Job/JobSeoService.php` menghasilkan meta title, description, canonical, Open Graph, Breadcrumb JSON-LD, dan Google `JobPosting` JSON-LD langsung dari database.
  - Pastikan `JobPosting` JSON-LD tidak dirender saat lowongan sudah `expired` atau tidak memenuhi syarat.
  - `SitemapController` (`/sitemap.xml`) dinamis (beranda, kategori, halaman statis, lowongan aktif) dan `/robots.txt`.
- **Verifikasi Selesai:**
  - Feature test memeriksa JSON-LD ada & valid pada lowongan aktif, tidak muncul pada lowongan expired, serta `/sitemap.xml` menghasilkan XML valid.

---

## Wave 3: Portal Employer Mandiri, Payment Gateway, Tracking & Moderasi

### `T3.1` Payment Gateway Modular (Midtrans, Xendit, Tripay & Mock)
- **Dependensi:** `T1.2`
- **Paralel:** Ya (bersama persiapan form `T3.2`)
- **Target File & Ruang Lingkup:**
  - `app/Services/Payment/PaymentGatewayInterface.php` dan `PaymentManager.php`.
  - Implementasi driver: `MidtransService`, `XenditService`, `TripayService`, dan `MockPaymentService` (untuk pengujian lokal & sandbox tanpa kredensial live).
  - `PaymentWebhookController` (`/webhooks/payment/{provider}`, bebas CSRF) dengan verifikasi signature kriptografi tiap provider, `DB::transaction` + `lockForUpdate()`, verifikasi kecocokan nominal terhadap database, idempotency check untuk callback duplikat, dan penyimpanan `callback_payload` aman.
  - Jangan pernah mempercayai redirect browser atau nominal dari frontend.
- **Verifikasi Selesai:**
  - Feature test signature valid vs ditolak (403), callback ganda tidak memproses ulang, dan selisih nominal ditolak.

### `T3.2` Form Pasang Loker 5 Langkah (`/pasang-loker`), Tracking (`/tracking/{code}`) & Invoice PDF
- **Dependensi:** `T1.3`, `T1.5`, `T3.1`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - Livewire `App\Livewire\Employer\EmployerJobForm` 5 step sesuai PRD 8.4 (Perusahaan, Lowongan, Lamaran, Paket & Kontak, Review & Submit) lengkap dengan progress indicator, validasi tiap step, state persisten saat kembali, upload logo dengan validasi MIME isi file (`finfo`), honeypot, dan rate limit per IP.
  - Submit dalam `DB::transaction`: simpan company, buat job berstatus `pending_review` (tidak auto-publish), buat `employer_orders` dengan `tracking_code` unik (`KJ-YYYY-NNNNN`), `invoice_number`, dan snapshot `total_amount` dari database paket, lalu buat transaksi payment.
  - Halaman `/pasang-loker/sukses`, halaman publik `/tracking/{code}` (tanpa menampilkan email/WA/PII pengirim), dan `InvoicePdfService` (DomPDF) di route invoice terproteksi kode tracking.
- **Verifikasi Selesai:**
  - Livewire test alur 5 step + navigasi kembali mempertahankan data, test `/tracking/{code}` menyembunyikan PII, test PDF invoice terunduh (Content-Type `application/pdf`).

### `T3.3` Modul Moderasi Lowongan, Employer Order & Master Data di Filament
- **Dependensi:** `T1.4`, `T3.2`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - `app/Services/Job/JobPublishingService.php` untuk transisi status & pengaturan masa aktif/featured paket.
  - Filament Resources: `JobResource`, `CompanyResource`, `JobCategoryResource`, `DistrictResource`, `EmployerOrderResource`, `PackageResource`, `PaymentResource`, `JobReportResource`, `AuditLogResource`.
  - Aksi moderasi di `JobResource` dan `EmployerOrderResource`: Approve & Publish, Edit & Publish, Reject (wajib alasan), Mark Verified, Mark Featured (set `featured_until`), Mark Urgent, Mark Expired. Seluruh aksi memanggil `AuditLogService`.
- **Verifikasi Selesai:**
  - Feature test tiap aksi moderasi mengubah status dengan benar, menulis `audit_logs`, dan mematuhi batasan role Moderator.

---

## Wave 4: Fitur AI (Provider Layer, Smart Ingest, Message Generator & CV ATS Tailor)

### `T4.1` AI Provider Layer, Prompt Versioning & Logging Aman
- **Dependensi:** `T1.2`
- **Paralel:** Tidak (fondasi seluruh fitur AI)
- **Target File & Ruang Lingkup:**
  - `AiProviderInterface` (`generate`, `analyzeImage`), `AiManager`, `GeminiProvider`, `GroqProvider`, `ClaudeProvider`, plus `MockAiProvider` untuk pengujian lokal/otomatis.
  - Mekanisme timeout (`AI_TIMEOUT=60`), retry terbatas (maks 2x pada error koneksi/5xx), fallback provider opsional, validasi struktur JSON di PHP, dan pencatatan ke `ai_usage_logs` tanpa menyimpan teks CV/PII.
  - Prompt berversi di `app/Services/Ai/Prompts/`: `job_extraction_v1`, `scam_detection_v1`, `application_message_v1`, `cv_tailor_v1`.
- **Verifikasi Selesai:**
  - Unit test dengan `Http::fake()` untuk Gemini, Groq, Claude, fallback, timeout, dan penolakan JSON cacat.

### `T4.2` AI Smart Ingest di Filament Admin (FR-03)
- **Dependensi:** `T3.3`, `T4.1`
- **Paralel:** Ya (bersama `T4.3` dan `T4.4`)
- **Target File & Ruang Lingkup:**
  - `JobDuplicateService` menghitung SHA-256 dari string ternormalisasi (`company_name`, `job_title`, `district`, `source_url`) untuk mendeteksi duplikat.
  - `JobExtractionService` menjalankan ekstraksi JSON + analisis risiko penipuan `0-100` (Low 0-29, Medium 30-59, High 60-79, Critical 80-100) dengan aturan ketat: field tak diketahui wajib `null`, tidak boleh mengarang gaji/kontak.
  - Halaman Filament `AiSmartIngestPage` & `AiIngestionResource`: mendukung paste teks, upload gambar poster (JPG/JPEG/PNG/WebP maks 3 MB, validasi MIME isi file), atau input URL sumber. Simpan original source untuk audit, tampilkan peringatan duplikat & risk score, dan biarkan admin mengedit seluruh hasil sebelum masuk/diterbitkan. Tidak pernah auto-publish.
- **Verifikasi Selesai:**
  - Feature test 3 mode input, deteksi duplikat SHA-256, klasifikasi risk level, dan jaminan tidak ada auto-publish.

### `T4.3` Application Message Generator Modal (FR-04)
- **Dependensi:** `T2.2`, `T4.1`
- **Paralel:** Ya (bersama `T4.2` dan `T4.4`)
- **Target File & Ruang Lingkup:**
  - `ApplicationMessageService` + Livewire `App\Livewire\Jobs\ApplicationMessageModal` di halaman detail `/loker/{slug}`.
  - Input nama lengkap, pendidikan terakhir, pengalaman singkat, pilihan format (`WhatsApp - Santai Sopan` atau `Email - Formal` dengan subject dan body terpisah).
  - Rate limit berbasis cache database: maksimal 5 generasi per IP per 10 menit. Escape seluruh output, tombol `Salin Teks`, `Buka WhatsApp` (deep link aman), dan `Buat Ulang`.
- **Verifikasi Selesai:**
  - Feature test format WA & Email, request ke-6 dalam 10 menit ditolak, dan payload XSS ter-escape.

### `T4.4` AI CV ATS Tailor (`/cek-cv`), Queue Job, PDF 1 Kolom & Retensi Privasi (FR-05)
- **Dependensi:** `T3.1`, `T4.1`
- **Paralel:** Ya (bersama `T4.2` dan `T4.3`)
- **Target File & Ruang Lingkup:**
  - `CvTextExtractorService` (PDF via `smalot/pdfparser`, DOCX via `ZipArchive` XML parser aman), `CvTailorService` (prompt anti-halusinasi ketat + validasi JSON PHP), dan `CvPdfService` (DomPDF layout 1 kolom ATS-friendly tanpa tabel kompleks/grafik skill).
  - Halaman & Livewire flow `/cek-cv`, `/cek-cv/checkout`, `/cek-cv/status/{code}`: pilih lowongan opsional (dukung `?job={slug}`), Upload CV (PDF/DOCX maks 2 MB, MIME check, simpan ke disk `private_cv`) atau Manual Input (tersimpan terenkripsi), data kontak, dan checkbox persetujuan UU PDP wajib. Harga diambil dinamis dari `settings` (default Rp15.000) dan di-snapshot saat order dibuat.
  - Webhook pembayaran `paid` men-dispatch `ProcessCvTailorJob` ke `queue_jobs`. Setelah selesai, set `download_expires_at` dan `data_expires_at` (+24 jam), kirim notifikasi email, dan tampilkan tombol unduh lewat `URL::temporarySignedRoute` (masa berlaku 24 jam).
  - Artisan command `cv:purge-expired` (dijadwalkan per jam) menghapus file asli & hasil yang melewati retensi serta mengosongkan `manual_input_payload` sambil menjaga catatan transaksi, plus `files:clean-temp` (harian).
- **Verifikasi Selesai:**
  - Feature test penuh: AI tidak berjalan sebelum webhook `paid`, file tersimpan hanya di private disk, signed URL valid mengunduh PDF & expired ditolak (403), `cv:purge-expired` menghapus file & payload manual.

---

## Wave 5: Monetisasi, Sponsor, Ekosistem Lokal & Admin Dashboard Lengkap

### `T5.1` Manajemen Sponsor & Integrasi Ekosistem Lokal (FR-11)
- **Dependensi:** `T2.2`, `T3.2`, `T4.4`
- **Paralel:** Ya (bersama `T5.2`)
- **Target File & Ruang Lingkup:**
  - `SponsorResource` di Filament (nama, deskripsi, logo, banner, destination URL, semua placement termasuk `career_info`, `left_rail`, dan `right_rail`, `start_at` sampai `end_at`, harga, status).
  - Halaman admin Rail Iklan Beranda dengan panel kiri dan kanan terpisah.
  - Komponen Blade `<x-sponsor-slot placement="..." />` menampilkan maksimal 1 sponsor aktif per area dengan label `Sponsor`, tanpa popup otomatis dan tanpa menutup informasi loker.
  - Kartu kontekstual berlabel `Partner`: WebsiteJambi di `/pasang-loker` & sukses pengajuan, serta partner `/panduan-melamar` dari tabel Sponsor & Partner dengan placement `career_info` dan maksimal satu partner aktif.
- **Verifikasi Selesai:**
  - Feature test sponsor hanya muncul pada rentang tanggal aktif dan aturan maksimal 1 promo kontekstual per area terpenuhi.

### `T5.2` Dashboard Widgets, Pengaturan Dinamis, User Management & Ekspor Promosi (FR-12)
- **Dependensi:** `T3.3`, `T4.2`, `T4.4`
- **Paralel:** Ya (bersama `T5.1`)
- **Target File & Ruang Lingkup:**
  - Filament Dashboard Widgets: total lowongan aktif, pending review, expired, perusahaan, pengajuan employer, transaksi, revenue, laporan terbuka, serta metrik AI CV (jumlah, success rate, rata-rata waktu proses).
  - Halaman & Resource Filament tersisa: `CvGenerationResource`, `UserResource` (Admin & Moderator), `SystemSettingsPage` (termasuk ubah harga CV & konfigurasi sistem), `SeoSettingsPage`, dan `PromoExportPage` / aksi ekspor teks promosi siap salin (format Instagram & WhatsApp) untuk lowongan terpublikasi.
- **Verifikasi Selesai:**
  - Feature test seluruh 15 modul admin dapat dibuka Admin, perubahan harga `cv_price` di admin langsung berubah di `/cek-cv`.

---

## Wave 6: Pengujian Menyeluruh, Audit UI/Keamanan & Kesiapan Deploy Hostinger

### `T6.1` Automated Regression, Security & Performance Check
- **Dependensi:** `T5.1`, `T5.2`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - Lengkapi seluruh automated test untuk memastikan 100% checklist PRD Section 17 (Public, AI, Employer, Payment, Admin, Security) tertutup.
  - Periksa tidak ada N+1 query di beranda/direktori/detail, tidak ada kredensial sensitif di repo, tidak ada kebocoran isi CV di file log, dan seluruh validasi upload memeriksa MIME isi file.
- **Verifikasi Selesai:**
  - `php artisan test` lulus 100% tanpa test skipped/failed.

### `T6.2` Verifikasi Browser End-to-End (Desktop & Mobile 375px), Aksesibilitas & Gate UI
- **Dependensi:** `T6.1`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - Jalankan aplikasi di server lokal dan klik seluruh kontrol interaktif di desktop (1280px) dan mobile (375px): beranda, filter `/loker`, detail loker + modal pesan + modal lapor, 5-step `/pasang-loker`, `/tracking/{code}`, `/cek-cv`, dan `/admin`.
  - Periksa nol error konsol, nol horizontal overflow, kontras WCAG AA, navigasi keyboard + tombol Escape pada modal, empty/loading/error state, serta kepatuhan larangan UI PRD Section 7.7 dan gate `antislop`.
- **Verifikasi Selesai:**
  - Laporan hasil klik-per-elemen dan pemeriksaan viewport semuanya PASS.

### `T6.3` Dokumentasi & Kesiapan Deploy Shared Hosting Hostinger PHP 8.4
- **Dependensi:** `T6.1`, `T6.2`
- **Paralel:** Tidak
- **Target File & Ruang Lingkup:**
  - Finalisasi `routes/console.php` memuat seluruh 6 jadwal PRD Section 15.3 (Expire Jobs harian, Expire Featured harian, Purge Expired CV per jam, Clean Temp Files harian, Process Queue per menit dengan `queue:work --stop-when-empty --max-time=50 --tries=3` + `withoutOverlapping()`, Check Pending Payments).
  - Tulis `docs/DEPLOY_HOSTINGER.md` lengkap berisi perintah binary `/opt/alt/php84/usr/bin/php` & `/usr/local/bin/composer`, build aset lokal sebelum deploy, struktur `public_html`, konfigurasi cron cPanel, permission `storage/app/private`, symlink `storage:link`, caching artisan, dan verifikasi webhook HTTPS.
- **Verifikasi Selesai:**
  - `php artisan schedule:list` menampilkan semua task sesuai jadwal, `composer validate --strict` dan `npm run build` lulus.
