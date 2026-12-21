# Implementation Plan KerjaJambi (MVP v2.0)

Dokumen ini menjabarkan rencana teknis pelaksanaan proyek **KerjaJambi** per fase (Wave 1 sampai Wave 6) dan per task (`T1.1` sampai `T6.3`), disusun langsung dari [PRD.md](./PRD.md) dan [TASKS.md](./TASKS.md).

> [!IMPORTANT]
> **Catatan Lingkungan & Path Proyek**
> - Workspace aktif berada di `/Users/iqbalrevianda/Development/swarnatech/kerjajambi`.
> - Lingkungan lokal terdeteksi: **PHP 8.3.30**, **Composer 2.7.1**, **Node v22.23.4**, **npm 10.9.9**, **ServBay MySQL**, dan **SQLite3**.
> - Target produksi: **Shared Hosting Hostinger (CloudLinux) PHP 8.4** (`/opt/alt/php84/usr/bin/php` dan `/usr/local/bin/composer`), tanpa Redis, Supervisor, Horizon, atau worker permanen.

---

## Ringkasan Alur Dependensi Antar Fase & Task

```mermaid
flowchart TD
    subgraph F1["Fase 1: Fondasi & Design System"]
        T1_1["T1.1 Bootstrap Laravel 12"] --> T1_2["T1.2 Skema DB, Enums, Models"]
        T1_2 --> T1_3["T1.3 Seeders Master & Demo"]
        T1_2 --> T1_4["T1.4 Filament v4, RBAC, Audit"]
        T1_1 --> T1_5["T1.5 Tailwind v4, Layout, 6 Static Pages"]
    end

    subgraph F2["Fase 2: Direktori Loker & SEO"]
        T1_3 --> T2_1["T2.1 Homepage & Direktori /loker"]
        T1_5 --> T2_1
        T2_1 --> T2_2["T2.2 Detail Loker, Clicks & Expired"]
        T2_2 --> T2_3["T2.3 Job Report & Expiry Scheduler"]
        T2_2 --> T2_4["T2.4 Technical SEO, JSON-LD & Sitemap"]
    end

    subgraph F3["Fase 3: Employer Portal, Payment & Moderasi"]
        T1_2 --> T3_1["T3.1 Payment Gateway & Webhook"]
        T1_3 --> T3_2["T3.2 Form 5 Step, Tracking & Invoice"]
        T1_5 --> T3_2
        T3_1 --> T3_2
        T1_4 --> T3_3["T3.3 Moderasi & Master Data Filament"]
        T3_2 --> T3_3
    end

    subgraph F4["Fase 4: Fitur AI & CV ATS Tailor"]
        T1_2 --> T4_1["T4.1 AI Provider Layer & Prompts"]
        T3_3 --> T4_2["T4.2 AI Smart Ingest Admin"]
        T4_1 --> T4_2
        T2_2 --> T4_3["T4.3 Application Message Generator"]
        T4_1 --> T4_3
        T3_1 --> T4_4["T4.4 AI CV ATS Tailor, Queue & Privasi"]
        T4_1 --> T4_4
    end

    subgraph F5["Fase 5: Monetisasi, Sponsor & Admin Lengkap"]
        T2_2 --> T5_1["T5.1 Sponsor & Ekosistem Lokal"]
        T3_2 --> T5_1
        T4_4 --> T5_1
        T3_3 --> T5_2["T5.2 Dashboard Widgets, Settings & Promo"]
        T4_2 --> T5_2
        T4_4 --> T5_2
    end

    subgraph F6["Fase 6: Testing, Audit UI & Deploy Hostinger"]
        T5_1 --> T6_1["T6.1 Regression, Security & Perf Test"]
        T5_2 --> T6_1
        T6_1 --> T6_2["T6.2 E2E Browser, A11y & UI Gate"]
        T6_2 --> T6_3["T6.3 Cron Schedule & Docs Hostinger"]
    end
```

---

## Aturan Keras Lintas Fase

1. **Kompatibilitas Shared Hosting:** `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`. Dilarang memakai Redis, Supervisor, Horizon, atau worker permanen.
2. **Nama Tabel Queue:** Tabel queue Laravel wajib `queue_jobs` dan `queue_job_batches` supaya tidak bentrok dengan tabel lowongan kerja `jobs`.
3. **Zero Auto-Publish:** Kiriman dari `/pasang-loker` maupun hasil ekstraksi AI Smart Ingest wajib masuk status `pending_review` dan hanya tayang setelah dimoderasi manusia.
4. **Privasi CV & UU PDP:** File CV wajib disimpan di disk privat `private_cv` (`storage/app/private/cv`), dilarang di disk `public`, dilarang masuk file log, dan dilarang menjalankan pemrosesan AI CV sebelum webhook pembayaran sah mengonfirmasi status `paid`.
5. **Larangan UI (PRD 7.7):** Dilarang memakai gradient background, glassmorphism, emoji sebagai ikon UI (gunakan Lucide Icons), card bertingkat berlebihan, animasi dekoratif berlebihan, atau ilustrasi AI generik.
6. **Bahasa & Copy:** Bahasa Indonesia natural tanpa karakter em dash atau en dash.

---

# FASE 1 (Wave 1): Fondasi, Skema Database, Admin Panel & Design System

**Tujuan Fase:** Menyiapkan proyek Laravel 12 yang terkunci versinya, seluruh skema database (infrastruktur, 13 tabel inti, 4 tabel pendukung), data master Jambi, panel admin Filament v4 dengan pemisahan peran Admin vs Moderator, plus fondasi UI Tailwind v4 beserta 6 halaman statis.

---

## Task `T1.1` Bootstrap Laravel 12 & Konfigurasi Shared Hosting

- **Dependensi:** Tidak ada (pembuka proyek)
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 3.1, 3.2, 3.3, 7, 15, 16

### Langkah Implementasi

1. **Inisialisasi Proyek Laravel 12** di `/Users/iqbalrevianda/Development/swarnatech/kerjajambi` sambil mempertahankan `PRD.md`, `TASKS.md`, `AGENTS.md`, `DESIGN.md`, `IMPLEMENTATION_PLAN.md`, `docs/`, serta proteksi `storage/app/private/.htaccess`.
2. **Pasang Dependency Composer & Lock Versi:**
   - `livewire/livewire` (v3.x sesuai kompatibilitas Filament v4)
   - `filament/filament:^4.0`
   - `barryvdh/laravel-dompdf`
   - `smalot/pdfparser`
   - Paket Blade Lucide Icons kompatibel Laravel 12
   - Verifikasi `tailwindcss` v4 + `@tailwindcss/vite` + `alpinejs` di `package.json`.
3. **Konfigurasi Inti Laravel:**
   - `config/app.php`: `timezone => 'Asia/Jakarta'`, `locale => 'id'`, `fallback_locale => 'id'`.
   - `config/queue.php`: driver `database` memakai `table => 'queue_jobs'`, `batching.table => 'queue_job_batches'`, `failed.table => 'failed_jobs'`.
   - `config/filesystems.php`: tambah disk `private_cv` (`storage/app/private/cv`, `serve => false`, `throw => true`) dan `private_ingest` (`storage/app/private/ingest`).
   - `config/kerjajambi.php`: konfigurasi terpusat untuk AI, Payment, CV, dan rate limit.
4. **Siapkan `.env.example`:** lengkapi sesuai PRD Section 16 (`QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, AI & Payment keys, `CV_PRICE=15000`, `CV_DOWNLOAD_EXPIRY=24`).

### Guardrails & Pitfalls
- Jangan biarkan instalasi Laravel menimpa dokumen fondasi atau `.htaccess` di `storage/app/private`.
- Jalankan `php artisan filament:assets` sejak awal agar aset CSS panel `/admin` terisolasi dari Tailwind v4 publik.

### Verifikasi Selesai
- `php artisan about` menampilkan Laravel 12, PHP 8.3, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`.
- `npm run build` selesai dengan exit code 0.
- `composer.lock`, `package-lock.json`, `config/kerjajambi.php` terbentuk.

---

## Task `T1.2` Skema Database Lengkap, Enums, Models & Factories

- **Dependensi:** `T1.1`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 9.1, 9.2, 13

### Langkah Implementasi

1. **Migrations Infrastruktur (6 tabel):** `queue_jobs`, `queue_job_batches`, `failed_jobs`, `cache`, `cache_locks`, `sessions` (ubah migration bawaan `jobs` menjadi `queue_jobs`).
2. **Migrations 13 Tabel Inti PRD:**
   - `users` (+`role`, `is_active`), `districts`, `job_categories` (+kolom SEO), `companies` (+softDeletes), `jobs` (+`featured_until`, `views_count`, `apply_instructions`, `rejection_reason`, softDeletes, index komposit `(status, expires_at, is_featured, is_verified, published_at)`, `source_hash`, `featured_until`, unique `slug`), `packages` (+`slug`, `priority_level`, `social_promo`), `employer_orders` (+`invoice_number`, `admin_notes`, `paid_at`), `payments` (+`idempotency_key`, `payment_method`, `expires_at`), `cv_generations` (+`tracking_code`, `input_mode`, `manual_input_payload`, `ai_provider`, `error_message`, `processed_at`), `job_reports` (+`reporter_ip_hash`), `sponsors`, `ai_ingestions` (+`duplicate_job_id`, `scam_risk_level`, `created_job_id`, `source_hash`), `audit_logs`.
3. **Migrations 4 Tabel Pendukung:** `settings`, `job_events`, `search_logs`, `ai_usage_logs`.
4. **PHP Backed Enums (`app/Enums/`):** 19 enum beserta method `label(): string` Bahasa Indonesia dan `color(): string`.
5. **Eloquent Models (`app/Models/`) & Factories (`database/factories/`):** 17 model dengan relasi lengkap, cast `encrypted:array` untuk `CvGeneration::manual_input_payload`, serta scopes `active()`, `featured()`, `expired()`, `defaultListingOrder()` di `Job`.

### Guardrails & Pitfalls
- Gunakan tipe kolom `string` yang divalidasi lewat PHP Backed Enum sebagai pengganti `ENUM` native MySQL agar migrasi berjalan mulus di MySQL 8 sekaligus SQLite test.

### Verifikasi Selesai
- `php artisan migrate:fresh` berjalan bersih di MySQL lokal.
- `php artisan test` (dengan `RefreshDatabase` di SQLite) lulus migrasi tanpa error.

---

## Task `T1.3` Seeders Data Wilayah Jambi, Kategori, Paket & Pengaturan Default

- **Dependensi:** `T1.2`
- **Eksekusi Paralel:** Ya (bersama `T1.4` dan `T1.5`)
- **Referensi PRD:** Section 6 (FR-01, FR-07), 12.3, 18

### Langkah Implementasi

1. `DistrictSeeder`: 11 kecamatan Kota Jambi + 4 area penyangga (Mendalo / Jambi Luar Kota, Kasang / Kumpeh Ulu, Sungai Gelam, Mestong).
2. `JobCategorySeeder`: 8 kategori utama PRD beserta ikon Lucide, `seo_title`, `seo_description`, dan `intro_content` lokal Jambi.
3. `PackageSeeder`: Basic (Rp50.000, 30 hari), Premium (Rp70.000, 30 hari, featured), Pro (Rp150.000, 30 hari, featured + prioritas tertinggi).
4. `SettingSeeder`: `cv_price=15000`, `cv_download_expiry=24`, meta SEO global, kontak resmi, URL partner ekosistem.
5. `AdminUserSeeder` & `DemoDataSeeder`: akun dev admin & moderator + 8 perusahaan & 20 lowongan uji (aktif, featured, verified, expired, Mendalo, gaji terbuka/tertutup) khusus non-production.

### Verifikasi Selesai
- `php artisan migrate:fresh --seed` berhasil dan `php artisan db:seed` ulang tetap idempotent tanpa duplikasi.

---

## Task `T1.4` Panel Filament v4, Otorisasi Admin vs Moderator & AuditLogService

- **Dependensi:** `T1.2`
- **Eksekusi Paralel:** Ya (bersama `T1.3` dan `T1.5`)
- **Referensi PRD:** Section 4.3, 4.4, 6 (FR-12), 11.1

### Langkah Implementasi

1. Konfigurasi panel `/admin` di `AdminPanelProvider` (primary color `#2563EB`), serta `canAccessPanel()` dan `is_active` guard pada `User`.
2. `app/Services/Audit/AuditLogService.php`: mencatat `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address` sambil menyaring field sensitif.
3. Policies (`app/Policies/`): pisahkan `admin` (akses penuh) dan `moderator` (hanya `Job`, `JobReport`, baca `Company`; ditolak `403` untuk `Payment`, `Package`, `Sponsor`, `User`, `AuditLog`, dan Settings).

### Verifikasi Selesai
- Feature test `/admin/login`, blokir user non-aktif, akses penuh Admin, `403` untuk Moderator di modul terlarang, serta pencatatan `audit_logs`.

---

## Task `T1.5` Design System Tailwind v4, Layout Publik & 6 Halaman Statis

- **Dependensi:** `T1.1`
- **Eksekusi Paralel:** Ya (bersama `T1.3` dan `T1.4`)
- **Referensi PRD:** Section 5.1, 5.2, 7.1 sampai 7.7, 19.2

### Langkah Implementasi

1. Token `@theme` di `resources/css/app.css` sesuai `DESIGN.md` (Inter, tombol/input 44px, radius 8px/12px, focus ring aksesibel, nol gradient/glassmorphism).
2. `resources/views/layouts/app.blade.php`: max-width 1200px, 4 menu utama + CTA Pasang Loker, mobile drawer Alpine.js dengan dukungan `Escape`, footer rapi.
3. Komponen Blade di `resources/views/components/`: `job-card`, `badge` (5 varian PRD), `empty-state`, `loading-state`, `error-state`, `breadcrumb`, `modal`.
4. `StaticPageController` dan 6 route statis: `/tentang-kami`, `/panduan-melamar`, `/tips-karier`, `/kebijakan-privasi` (memuat retensi 24 jam CV & UU PDP), `/syarat-ketentuan`, `/kontak`.

### Verifikasi Selesai
- `npm run build` bersih, 6 route statis merespons HTTP 200, nol overflow horizontal di 375px.

### Gate Fase 1
Seluruh test `T1.1` sampai `T1.5` lulus, `php artisan migrate:fresh --seed` bersih, `/admin/login` terbuka, dan `npm run build` sukses.

---

# FASE 2 (Wave 2): Direktori Lowongan, Pencarian, Detail, Pelaporan & SEO

**Tujuan Fase:** Membangun seluruh pengalaman inti pencari kerja di halaman publik, dari beranda, pencarian dan filter tanpa JS, halaman detail dan tracking klik, pelaporan, scheduler kedaluwarsa, hingga Technical SEO.

---

## Task `T2.1` Homepage (`/`) & Direktori Pencarian Lowongan (`/loker`, `/loker/kategori/{slug}`)

- **Dependensi:** `T1.3`, `T1.5`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 6 (FR-01), 8.1, 8.2, 12.3, 13, 14

### Langkah Implementasi

1. `JobSearchService`: query `Job::active()->with(['company', 'category', 'district'])` mendukung 7 parameter (`q`, `district`, `category`, `education`, `job_type`, `salary_disclosed`, `sort`), urutan default `is_featured DESC, is_verified DESC, published_at DESC`, pagination 15/halaman dengan `withQueryString()`.
2. `AnalyticsService`: catat kata kunci dan filter aktif ke `search_logs`.
3. `HomeController` & `resources/views/home.blade.php` sesuai urutan PRD 8.1.
4. `JobListingController` untuk `/loker` (sidebar filter desktop, drawer mobile Alpine.js, form GET standar agar bekerja penuh tanpa JS, empty state `"Belum ada lowongan yang sesuai dengan pencarianmu."` + CTA `Hapus Filter`) dan `/loker/kategori/{slug}` dengan konten SEO lokal.

### Verifikasi Selesai
- Feature test kombinasi 7 filter, pagination menjaga query string, lowongan non-published/expired tersembunyi, gaji tersembunyi saat `salary_disclosed=false`, dan `search_logs` tercatat.

---

## Task `T2.2` Halaman Detail Lowongan (`/loker/{slug}`), Pelacakan Klik & Penanganan Kedaluwarsa

- **Dependensi:** `T2.1`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 6 (FR-02), 8.3, 13

### Langkah Implementasi

1. `JobDetailController` & `resources/views/jobs/show.blade.php`: blok A sampai F lengkap termasuk Anti-Scam Notice wajib; status `draft`/`pending_review`/`rejected` mengembalikan 404; tambah `views_count` dan `job_events` (`view`).
2. `ApplyRedirectController` (`GET /loker/{slug}/lamar`): validasi tujuan WA/email/URL aman, increment `apply_clicks`, tulis `job_events` per kanal, lalu redirect.
3. Prioritas CTA (1. Lamar Sekarang, 2. Buat Pesan Lamaran, 3. Sesuaikan CV, sekunder Laporkan Loker) + sticky application bar hanya di mobile.
4. Mode `expired`: tetap HTTP 200 untuk menjaga indeks Google, tampilkan badge `Kedaluwarsa`, nonaktifkan CTA utama, tampilkan info penutupan dan 3 lowongan alternatif aktif.

### Verifikasi Selesai
- Feature test detail aktif vs expired, click counter & `job_events` bertambah, lowongan expired menolak redirect `/lamar`.

---

## Task `T2.3` Pelaporan Lowongan (FR-09) & Scheduler Kedaluwarsa (FR-10)

- **Dependensi:** `T2.2`
- **Eksekusi Paralel:** Ya (bersama `T2.4`)
- **Referensi PRD:** Section 6 (FR-09, FR-10), 11.4, 15.3

### Langkah Implementasi

1. Livewire `App\Livewire\Jobs\JobReportModal`: 6 kategori laporan PRD, deskripsi, kontak opsional, honeypot, rate limit per IP lewat cache DB, simpan `reporter_ip_hash`. Tidak pernah menghapus atau menyembunyikan lowongan otomatis.
2. `JobExpiryService` + Artisan command `jobs:expire` dan `jobs:expire-featured`, didaftarkan harian di `routes/console.php`.

### Verifikasi Selesai
- Feature test submit laporan, honeypot, rate limit, plus test `jobs:expire` dan `jobs:expire-featured`.

---

## Task `T2.4` Technical SEO, Google `JobPosting` JSON-LD, Sitemap & Robots

- **Dependensi:** `T2.2`
- **Eksekusi Paralel:** Ya (bersama `T2.3`)
- **Referensi PRD:** Section 12.1, 12.2, 12.3

### Langkah Implementasi

1. `JobSeoService`: menghasilkan unique title, meta description, canonical, Open Graph, `BreadcrumbList` JSON-LD, dan Google `JobPosting` JSON-LD langsung dari database. Jangan render `JobPosting` pada lowongan `expired`, dan jangan sertakan `baseSalary` jika `salary_disclosed=false`.
2. `SitemapController` (`/sitemap.xml`, cache DB 15 menit) dan `RobotsController` (`/robots.txt`).

### Verifikasi Selesai
- Feature test JSON-LD aktif vs absen pada expired, validitas XML `/sitemap.xml`, dan isi `/robots.txt`.

### Gate Fase 2
Seluruh fitur direktori publik, detail, laporan, expiry, dan SEO lulus automated test.

---

# FASE 3 (Wave 3): Portal Employer Mandiri, Payment Gateway, Tracking & Moderasi

**Tujuan Fase:** Menghubungkan form pasang loker mandiri, pembayaran modular yang aman & idempotent, pelacakan publik bebas PII, invoice PDF, dan moderasi admin.

---

## Task `T3.1` Payment Gateway Modular (Midtrans, Xendit, Tripay & Mock)

- **Dependensi:** `T1.2`
- **Eksekusi Paralel:** Ya (bersama persiapan `T3.2`)
- **Referensi PRD:** Section 6 (FR-08), 9.1, 11.1

### Langkah Implementasi

1. `PaymentGatewayInterface`, `PaymentManager`, dan 4 driver: `MidtransService`, `XenditService`, `TripayService`, `MockPaymentService`.
2. `PaymentWebhookController` (`POST /webhooks/payment/{provider}`, bebas CSRF): verifikasi signature kriptografi (tolak 403 bila gagal) -> `DB::transaction()` + `lockForUpdate()` -> cek kecocokan nominal terhadap `payments.amount` (tolak 422 bila selisih) -> idempotency check untuk callback ganda -> simpan `callback_payload` terfilter -> panggil `PaymentFulfillmentService`.
3. Command `payments:check-pending` untuk memeriksa pembayaran pending yang jatuh tempo.

### Verifikasi Selesai
- Feature test signature valid vs 403, selisih nominal 422, dan callback ganda idempotent.

---

## Task `T3.2` Form Pasang Loker 5 Langkah (`/pasang-loker`), Tracking (`/tracking/{code}`) & Invoice PDF

- **Dependensi:** `T1.3`, `T1.5`, `T3.1`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 6 (FR-06, FR-07), 8.4, 11.3, 11.4

### Langkah Implementasi

1. Livewire `App\Livewire\Employer\EmployerJobForm` 5 step: Perusahaan (upload logo dengan validasi MIME `finfo`), Lowongan, Lamaran, Paket & Kontak (harga dari DB `packages`), Review & Submit (honeypot + rate limit IP). Data tetap utuh saat kembali ke langkah sebelumnya.
2. `EmployerOrderService` dalam `DB::transaction()`: simpan `Company`, buat `Job` (`pending_review`, tidak auto-publish), buat `EmployerOrder` (`KJ-YYYY-NNNNN`, `invoice_number`, snapshot `total_amount` dari paket DB), dan buat `Payment`.
3. Halaman `/pasang-loker/sukses`, `/tracking/{code}` (wajib menyembunyikan email, WA, dan nama kontak pengirim), serta `InvoicePdfService` (DomPDF) di `/tracking/{code}/invoice`.

### Verifikasi Selesai
- Livewire test 5 step + navigasi kembali, verifikasi job berstatus `pending_review`, `/tracking/{code}` bebas PII, dan invoice PDF ber-Content-Type `application/pdf`.

---

## Task `T3.3` Modul Moderasi Lowongan, Employer Order & Master Data di Filament

- **Dependensi:** `T1.4`, `T3.2`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 4.3, 4.4, 6 (FR-07, FR-12)

### Langkah Implementasi

1. `JobPublishingService` untuk seluruh transisi status atomik yang menulis `audit_logs` (`approveAndPublish` termasuk aktivasi `featured_until` dari paket lunas, `reject` wajib alasan, `toggleVerified`, `toggleFeatured`, `toggleUrgent`, `markExpired`).
2. Filament Resources: `JobResource` (dengan 7 aksi moderasi PRD FR-12), `EmployerOrderResource`, `CompanyResource`, `JobCategoryResource`, `DistrictResource`, `PackageResource`, `PaymentResource`, `JobReportResource`, `AuditLogResource`.

### Verifikasi Selesai
- Feature test seluruh aksi moderasi, penulisan `audit_logs`, wajib alasan saat reject, dan pembatasan role Moderator.

### Gate Fase 3
Alur pasang loker, payment webhook, tracking bebas PII, invoice PDF, dan moderasi Filament lulus penuh.

---

# FASE 4 (Wave 4): Fitur AI (Provider Layer, Smart Ingest, Message Generator & CV ATS Tailor)

**Tujuan Fase:** Membangun layer AI modular yang tahan error dan aman dari kebocoran log, lalu menyambungkannya ke AI Smart Ingest, Application Message Generator, dan AI CV ATS Tailor berbayar.

---

## Task `T4.1` AI Provider Layer, Prompt Versioning & Logging Aman

- **Dependensi:** `T1.2`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 10.1, 10.2, 10.3, 13

### Langkah Implementasi

1. `AiProviderInterface` (`generate`, `analyzeImage`), `AiManager`, `GeminiProvider`, `GroqProvider`, `ClaudeProvider`, `MockAiProvider`.
2. Timeout `AI_TIMEOUT=60`, retry maks 2 kali pada error jaringan/5xx/429, fallback provider opsional, validasi schema JSON di PHP, dan pencatatan ke `ai_usage_logs` tanpa menyimpan teks CV/PII.
3. Prompt berversi di `app/Services/Ai/Prompts/`: `job_extraction_v1`, `scam_detection_v1`, `application_message_v1`, `cv_tailor_v1`.

### Verifikasi Selesai
- Unit test dengan `Http::fake()` untuk 3 provider, retry/fallback, timeout, penolakan JSON cacat, dan integritas `ai_usage_logs`.

---

## Task `T4.2` AI Smart Ingest di Filament Admin (FR-03)

- **Dependensi:** `T3.3`, `T4.1`
- **Eksekusi Paralel:** Ya (bersama `T4.3` dan `T4.4`)
- **Referensi PRD:** Section 6 (FR-03), 11.3

### Langkah Implementasi

1. `JobDuplicateService`: hitung SHA-256 dari string ternormalisasi (`company_name`, `job_title`, `district`, `source_url`).
2. `JobExtractionService`: dukung paste teks, upload gambar (JPG/JPEG/PNG/WebP maks 3 MB, validasi MIME `finfo`), dan URL sumber (dengan proteksi anti-SSRF menolak IP private/lokal). Field tak diketahui wajib `null`, hitung `scam_risk_score` 0-100 dan level Low/Medium/High/Critical. Simpan sumber asli untuk audit, nol auto-publish.
3. `AiSmartIngestPage` dan `AiIngestionResource` di Filament dengan layar review side-by-side agar admin dapat mengedit seluruh hasil ekstraksi.

### Verifikasi Selesai
- Feature test 3 mode input, penolakan MIME palsu dan SSRF, deteksi duplikat SHA-256, klasifikasi 4 risk level, dan jaminan nol auto-publish.

---

## Task `T4.3` Application Message Generator Modal (FR-04)

- **Dependensi:** `T2.2`, `T4.1`
- **Eksekusi Paralel:** Ya (bersama `T4.2` dan `T4.4`)
- **Referensi PRD:** Section 6 (FR-04), 11.1, 11.4

### Langkah Implementasi

1. `ApplicationMessageService` + Livewire `App\Livewire\Jobs\ApplicationMessageModal` di `/loker/{slug}`.
2. Format `WhatsApp - Santai Sopan` dan `Email - Formal` (subject dan body terpisah), rate limit cache database maks 5 generasi per IP per 10 menit, escape penuh output, tombol `Salin Teks`, `Buka WhatsApp`, `Buat Ulang`.

### Verifikasi Selesai
- Feature test format WA & Email, penolakan request ke-6 dalam 10 menit, dan escaping payload XSS.

---

## Task `T4.4` AI CV ATS Tailor (`/cek-cv`), Queue Job, PDF 1 Kolom & Retensi Privasi (FR-05)

- **Dependensi:** `T3.1`, `T4.1`
- **Eksekusi Paralel:** Ya (bersama `T4.2` dan `T4.3`)
- **Referensi PRD:** Section 6 (FR-05), 8.5, 11.2, 11.3, 15.2, 15.3

### Langkah Implementasi

1. `CvTextExtractorService`: validasi MIME `finfo` PDF/DOCX maks 2 MB, ekstrak PDF via `smalot/pdfparser` dan DOCX via `ZipArchive` + XML aman (`LIBXML_NONET`).
2. `CvTailorService` (anti-halusinasi + validasi JSON PHP) & `CvPdfService` (DomPDF layout 1 kolom ATS-friendly ke disk `private_cv`).
3. Alur `/cek-cv` (dukung `?job={slug}`, Upload ke `private_cv` atau Manual Input terenkripsi `encrypted:array`, kontak wajib, checkbox UU PDP wajib, snapshot harga dinamis dari `settings`), `/cek-cv/checkout`, dan `/cek-cv/status/{code}` (polling status).
4. `ProcessCvTailorJob` di-dispatch **hanya** oleh `PaymentFulfillmentService` setelah webhook `paid`, lalu set `download_expires_at` dan `data_expires_at` (+24 jam), kirim notifikasi email, dan layani unduhan lewat `URL::temporarySignedRoute` 24 jam.
5. Commands `cv:purge-expired` (per jam: hapus file asli & hasil di `private_cv` + kosongkan `manual_input_payload`, jaga catatan transaksi) dan `files:clean-temp` (harian).

### Verifikasi Selesai
- Feature test penuh: AI tidak jalan sebelum webhook `paid`, file hanya di `private_cv`, signed URL valid vs 403 expired, `cv:purge-expired` menghapus file & payload manual, serta nol kebocoran isi CV di log.

### Gate Fase 4
Seluruh fitur AI dan proteksi privasi CV lulus test penuh.

---

# FASE 5 (Wave 5): Monetisasi, Sponsor, Ekosistem Lokal & Admin Dashboard Lengkap

**Tujuan Fase:** Melengkapi slot sponsor, kartu partner ekosistem kontekstual, widgets dashboard, pengaturan dinamis, manajemen user, dan ekspor teks promosi.

---

## Task `T5.1` Manajemen Sponsor & Integrasi Ekosistem Lokal (FR-11)

- **Dependensi:** `T2.2`, `T3.2`, `T4.4`
- **Eksekusi Paralel:** Ya (bersama `T5.2`)
- **Referensi PRD:** Section 6 (FR-11), 7.7

### Langkah Implementasi

1. `SponsorResource` di Filament khusus Admin.
2. Komponen `<x-sponsor-slot placement="..." />`: maksimal satu sponsor aktif per placement sesuai rentang tanggal, label `Sponsor`, tanpa popup.
3. Halaman Beranda memakai placement `left_rail` dan `right_rail` untuk rail sticky pada layar 1600 px atau lebih. Admin mengubah keduanya melalui panel terpisah di `HomeSponsorRailsPage`. Halaman `/panduan-melamar` memakai placement `career_info` sebagai kartu Partner dinamis dari tabel Sponsor & Partner.

### Verifikasi Selesai
- Feature test rentang tanggal sponsor, batas 1 promo kontekstual per area, dan targeting Manokos khusus Mendalo.

---

## Task `T5.2` Dashboard Widgets, Pengaturan Dinamis, User Management & Ekspor Promosi (FR-12)

- **Dependensi:** `T3.3`, `T4.2`, `T4.4`
- **Eksekusi Paralel:** Ya (bersama `T5.1`)
- **Referensi PRD:** Section 4.3, 6 (FR-12), 13

### Langkah Implementasi

1. Dashboard Widgets Filament: statistik lowongan, statistik bisnis & revenue Admin, metrik AI CV (`ai_usage_logs`), dan tabel antrian moderasi.
2. Lengkapi 15 modul admin: `CvGenerationResource`, `UserResource` (cegah admin menonaktifkan/menghapus diri sendiri), `SystemSettingsPage`, `SeoSettingsPage`, serta `PromoExportPage` + aksi ekspor teks promosi format Instagram & WhatsApp.

### Verifikasi Selesai
- Feature test 15 modul admin terbuka tanpa error 500, perubahan `cv_price` di admin langsung memperbarui `/cek-cv`, Moderator ditolak `403` di halaman Admin-only.

### Gate Fase 5
Seluruh 15 modul admin, sponsor, dan ekosistem lokal lulus verifikasi.

---

# FASE 6 (Wave 6): Pengujian Menyeluruh, Audit UI/Keamanan & Kesiapan Deploy Hostinger

**Tujuan Fase:** Membuktikan kesiapan MVP 100% sesuai PRD Section 17 lewat regresi otomatis, audit keamanan/query, pengujian browser nyata desktop & mobile 375px, serta dokumentasi deploy Hostinger PHP 8.4.

---

## Task `T6.1` Automated Regression, Security & Performance Check

- **Dependensi:** `T5.1`, `T5.2`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 11, 14, 17

### Langkah Implementasi

1. Tutup seluruh checklist PRD Section 17 dengan automated tests di `tests/Feature/` dan `tests/Unit/`.
2. Uji `Model::preventLazyLoading()` untuk membuktikan nol N+1 query pada beranda, direktori, kategori, dan detail loker.
3. Audit repo & log: nol credential ter-commit, nol isi CV di log, nol `{!! !!}` pada input user, seluruh upload memvalidasi MIME isi file.

### Verifikasi Selesai
- `php artisan test` lulus 100% (0 failed, 0 skipped).

---

## Task `T6.2` Verifikasi Browser End-to-End (Desktop & Mobile 375px), Aksesibilitas & Gate UI

- **Dependensi:** `T6.1`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 7.6, 7.7, 8, 14, 17

### Langkah Implementasi

1. Uji klik nyata di browser pada desktop 1280px dan mobile 375px untuk seluruh alur publik, employer 5 step, tracking, CV Tailor, dan Filament `/admin`.
2. Cek nol console error, nol asset 404, nol horizontal overflow di 375px, kontras WCAG AA, tap target >= 44px, navigasi keyboard + tombol `Escape`, serta gate `antislop` dan PRD Section 7.7.

### Verifikasi Selesai
- Seluruh pemeriksaan desktop 1280px & mobile 375px PASS tanpa temuan tersisa.

---

## Task `T6.3` Dokumentasi & Kesiapan Deploy Shared Hosting Hostinger PHP 8.4

- **Dependensi:** `T6.1`, `T6.2`
- **Eksekusi Paralel:** Tidak
- **Referensi PRD:** Section 15.1 sampai 15.4, 16

### Langkah Implementasi

1. Finalisasi `routes/console.php` dengan 6 jadwal PRD Section 15.3.
2. Tulis `docs/DEPLOY_HOSTINGER.md` berisi binary `/opt/alt/php84/usr/bin/php` & `/usr/local/bin/composer`, build aset lokal sebelum deploy, struktur `public_html`, cron cPanel 1 baris, permission `storage/app/private`, `storage:link`, artisan caching, dan verifikasi webhook HTTPS.
3. Lengkapi `README.md` panduan setup lokal.

### Verifikasi Selesai
- `php artisan schedule:list` menampilkan 6 jadwal tepat, `composer validate --strict`, `npm run build`, dan `php artisan test` semuanya lulus.
