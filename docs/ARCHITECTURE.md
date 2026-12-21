# Arsitektur Sistem & Blueprint Folder KerjaJambi

Dokumen ini menjabarkan struktur direktori proyek, peta route HTTP, rancangan 23 tabel database, kontrak service layer, serta pola eksekusi queue dan cron di shared hosting Hostinger.

---

## 1. Struktur Folder Website Lengkap

```text
kerjajambi/
├── AGENTS.md                         # Kontrak aturan coding & keamanan proyek
├── DESIGN.md                         # Token warna, tipografi, komponen, larangan UI
├── IMPLEMENTATION_PLAN.md            # Rencana kerja per fase (Wave 1-6) & per task
├── PRD.md                            # Product Requirements Document v2.0
├── TASKS.md                          # Papan tugas & gate verifikasi
├── .env.example                      # Template variabel environment produksi & lokal
├── .gitignore                        # Pengecualian file sensitif, vendor, dan private storage
│
├── app/
│   ├── Console/Commands/             # jobs:expire, jobs:expire-featured, cv:purge-expired,
│   │                                 # files:clean-temp, payments:check-pending
│   ├── Enums/                        # PHP Backed Enums (JobStatus, UserRole, PaymentStatus, dll.)
│   ├── Filament/
│   │   ├── Pages/                    # AiSmartIngestPage, SystemSettingsPage, SeoSettingsPage, PromoExportPage
│   │   ├── Resources/                # 11+ Resource CRUD & Moderasi (Job, Company, Order, dll.)
│   │   └── Widgets/                  # JobStatsOverview, BusinessStatsOverview, AiMetricsWidget, dll.
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Career/               # CvTailorController, CvDownloadController (signed route)
│   │   │   ├── Employer/             # OrderTrackingController, InvoicePdfController
│   │   │   ├── Public/               # HomeController, JobListingController, JobDetailController,
│   │   │   │                         # ApplyRedirectController, StaticPageController
│   │   │   ├── Seo/                  # SitemapController, RobotsController
│   │   │   └── Webhook/              # PaymentWebhookController (CSRF exempt, HMAC/SHA verified)
│   │   └── Requests/                 # Form Request validation classes
│   ├── Jobs/                         # ProcessCvTailorJob (dijalankan via queue_jobs)
│   ├── Livewire/
│   │   ├── Career/                   # CvTailorForm, CvGenerationStatus
│   │   ├── Components/               # Komponen Livewire utilitas bersama
│   │   ├── Employer/                 # EmployerJobForm (5-step wizard)
│   │   └── Jobs/                     # JobReportModal, ApplicationMessageModal
│   ├── Models/                       # 17 Eloquent Models + scopes & encrypted casts
│   ├── Policies/                     # RBAC Admin vs Moderator per model/resource
│   └── Services/
│       ├── Ai/
│       │   ├── Prompts/              # job_extraction_v1, scam_detection_v1,
│       │   │                         # application_message_v1, cv_tailor_v1
│       │   ├── AiProviderInterface.php
│       │   ├── AiManager.php
│       │   ├── GeminiProvider.php
│       │   ├── GroqProvider.php
│       │   ├── ClaudeProvider.php
│       │   ├── MockAiProvider.php
│       │   ├── JobExtractionService.php
│       │   ├── ApplicationMessageService.php
│       │   └── CvTailorService.php
│       ├── Analytics/                # AnalyticsService (search_logs, job_events)
│       ├── Audit/                    # AuditLogService
│       ├── Job/                      # JobSearchService, JobPublishingService,
│       │                             # JobExpiryService, JobDuplicateService, JobSeoService
│       ├── Payment/                  # PaymentGatewayInterface, PaymentManager,
│       │                             # MidtransService, XenditService, TripayService,
│       │                             # MockPaymentService, PaymentFulfillmentService, EmployerOrderService
│       └── Pdf/                      # CvTextExtractorService, CvPdfService, InvoicePdfService
│
├── config/
│   └── kerjajambi.php                # Konfigurasi AI, Payment, CV retensi, dan rate limit
│
├── database/
│   ├── factories/                    # Factories lengkap beserta state published/featured/expired
│   ├── migrations/                   # 6 tabel infrastruktur + 13 tabel inti + 4 tabel pendukung
│   └── seeders/                      # DistrictSeeder, JobCategorySeeder, PackageSeeder,
│                                     # SettingSeeder, AdminUserSeeder, DemoDataSeeder
│
├── docs/
│   ├── ARCHITECTURE.md               # Blueprint arsitektur sistem (dokumen ini)
│   └── DEPLOY_HOSTINGER.md           # Panduan deploy shared hosting Hostinger PHP 8.4 (T6.3)
│
├── resources/
│   ├── css/app.css                   # Tailwind CSS v4 @theme tokens sesuai DESIGN.md
│   ├── js/app.js                     # Alpine.js / Livewire entry minimal
│   └── views/
│       ├── career/                   # Halaman /cek-cv, checkout, status/{code}
│       ├── components/               # job-card, badge, empty-state, loading-state, error-state,
│       │                             # breadcrumb, modal, sponsor-slot, ecosystem-partner
│       ├── employer/                 # Halaman /pasang-loker, sukses, /tracking/{code}
│       ├── jobs/                     # Halaman /loker, kategori/{slug}, detail /loker/{slug}
│       ├── layouts/app.blade.php     # Layout utama max-width 1200px + mobile drawer
│       ├── livewire/                 # Template komponen Livewire (wizard, modal, polling)
│       ├── pages/                    # 6 halaman statis publik + beranda
│       └── pdf/                      # invoice.blade.php, cv-ats.blade.php (1 kolom murni)
│
├── routes/
│   ├── web.php                       # Route publik, employer, CV, signed download, webhook, SEO
│   └── console.php                   # 6 jadwal Artisan / Scheduler untuk cron cPanel
│
├── storage/app/private/
│   ├── .htaccess                     # Blokir total akses langsung web server
│   ├── cv/
│   │   ├── originals/                # Unggahan CV asli (hapus otomatis maks 24 jam)
│   │   └── outputs/                  # PDF hasil AI CV Tailor (hapus otomatis maks 24 jam)
│   └── ingest/                       # Arsip poster gambar untuk AI Smart Ingest admin
│
└── tests/
    ├── Feature/
    │   ├── Admin/                    # RBAC, moderasi, AI Smart Ingest, dashboard & settings
    │   ├── Career/                   # Alur bayar -> queue -> signed download -> purge CV
    │   ├── Employer/                 # Wizard 5 step, tracking bebas PII, invoice PDF
    │   ├── Jobs/                     # Command expiry & featured expiry
    │   ├── Payment/                  # Signature webhook, selisih nominal, idempotency
    │   ├── Public/                   # Homepage, filter 7 param, detail, klik, report, message, sponsor
    │   └── Seo/                      # JSON-LD JobPosting aktif/expired, sitemap.xml, robots.txt
    └── Unit/
        ├── Ai/                       # Http::fake() Gemini/Groq/Claude, retry, fallback, validator
        └── Services/                 # Unit test service pendukung
```

---

## 2. Sitemap & Peta Route

### A. Halaman Publik & Direktori Lowongan

| Method | URI | Handler | Akses / Rate Limit | Catatan SEO & Privasi |
|---|---|---|---|---|
| `GET` | `/` | `HomeController@index` | Publik | Indexable, meta canonical, sticky sponsor rails pada layar 1600 px atau lebih |
| `GET` | `/maintenance` | `MaintenancePageController` | Publik saat mode aktif | Halaman khusus berstatus 503; URL publik lain diarahkan ke sini |
| `GET` | `/admin/homepage-sponsor-rails` | `HomeSponsorRailsPage` | Admin | Panel kiri dan kanan dikelola terpisah |
| `GET` | `/admin/settings` | `SettingsPage` | Admin | Toggle mode maintenance untuk halaman publik |
| `GET` | `/loker` | `JobListingController@index` | Publik | 7 filter query string, pagination 15 |
| `GET` | `/loker/kategori/{slug}` | `JobListingController@category` | Publik | Konten SEO lokal per kategori |
| `GET` | `/loker/{slug}` | `JobDetailController@show` | Publik | HTTP 200 untuk `published` dan `expired` |
| `GET` | `/loker/{slug}/lamar` | `ApplyRedirectController@redirect` | Publik | Catat klik per kanal, tolak jika expired |

### B. Halaman Statis Informasi & Kepatuhan

| Method | URI | Handler | Catatan |
|---|---|---|---|
| `GET` | `/tentang-kami` | `StaticPageController@about` | Profil KerjaJambi |
| `GET` | `/panduan-melamar` | `StaticPageController@guide` | Memuat maksimal satu partner aktif dari placement `career_info`, atau CTA kerja sama saat kosong |
| `GET` | `/tips-karier` | `StaticPageController@tips` | Informasi karier lokal |
| `GET` | `/kebijakan-privasi` | `StaticPageController@privacy` | Retensi 24 jam CV & ketentuan UU PDP |
| `GET` | `/syarat-ketentuan` | `StaticPageController@terms` | Ketentuan employer & pencari kerja |
| `GET` | `/kontak` | `StaticPageController@contact` | Kontak resmi KerjaJambi |

### C. Employer Portal, Tracking & Invoice

| Method | URI | Handler | Akses / Rate Limit | Catatan Privasi |
|---|---|---|---|---|
| `GET` | `/pasang-loker` | `EmployerJobForm` (Livewire) | Publik, rate limit 5x/jam per IP | Selalu buat job berstatus `pending_review` |
| `GET` | `/pasang-loker/sukses` | `OrderTrackingController@success` | Publik | Tampilkan tracking code & link bayar |
| `GET` | `/tracking/{code}` | `OrderTrackingController@show` | Publik, `noindex` di robots | Dilarang tampilkan email/WA/nama pengirim |
| `GET` | `/tracking/{code}/invoice` | `InvoicePdfController@download` | Publik terproteksi kode unik | Output DomPDF `application/pdf` |

### D. AI CV ATS Tailor & Unduhan Privat

| Method | URI | Handler | Akses / Rate Limit | Catatan Privasi |
|---|---|---|---|---|
| `GET` | `/cek-cv` | `CvTailorForm` (Livewire) | Publik, mendukung `?job={slug}` | Harga dinamis dari DB `settings` |
| `GET` | `/cek-cv/checkout` | `CvTailorController@checkout` | Publik | Arahkan ke halaman pembayaran gateway |
| `GET` | `/cek-cv/status/{code}` | `CvGenerationStatus` (Livewire) | Publik, `noindex` di robots | Polling status tanpa bocorkan isi CV |
| `GET` | `/cek-cv/download/{code}` | `CvDownloadController@download` | Middleware `signed`, berlaku 24 jam | Baca dari disk `private_cv`, 403 bila expired |

### E. Webhook Payment, Technical SEO & Admin

| Method | URI | Handler | Keamanan |
|---|---|---|---|
| `POST` | `/webhooks/payment/{provider}` | `PaymentWebhookController@handle` | Bebas CSRF, verifikasi signature, `lockForUpdate()`, cek nominal |
| `GET` | `/sitemap.xml` | `SitemapController@index` | Cache database 15 menit, hanya loker aktif |
| `GET` | `/robots.txt` | `RobotsController@index` | Disallow `/admin`, `/tracking/`, `/cek-cv/status/`, `/webhooks/` |
| `GET`/`POST` | `/admin/*` | Panel Filament v4 | Guard auth + `is_active` + `UserRole` (`admin` / `moderator`) |

---

## 3. Rancangan 23 Tabel Database

### A. 6 Tabel Infrastruktur Laravel
1. `queue_jobs`: antrean database queue (nama khusus agar tidak bentrok dengan tabel `jobs` lowongan kerja).
2. `queue_job_batches`: manajemen batch job queue.
3. `failed_jobs`: pencatatan job gagal beserta exception aman.
4. `cache` & `cache_locks`: database cache untuk rate limit, sitemap, dan setting.
5. `sessions`: driver session database kompatibel shared hosting.

### B. 13 Tabel Inti PRD

| Tabel | Kolom Kunci & Catatan Teknis | Index & Relasi Penting |
|---|---|---|
| `users` | `id`, `name`, `email`, `password`, `role` (`admin`/`moderator`), `is_active` | Unique `email` |
| `districts` | `id`, `name`, `slug`, `city`, `is_active` | Unique `slug` (11 Kec. Kota Jambi + 4 penyangga) |
| `job_categories` | `id`, `name`, `slug`, `icon`, `seo_title`, `seo_description`, `intro_content`, `sort_order`, `is_active` | Unique `slug` |
| `companies` | `id`, `name`, `slug`, `logo`, `description`, `address`, `district_id`, `phone`, `email`, `website`, `instagram`, `verification_status`, `softDeletes` | Unique `slug`, FK `district_id` |
| `jobs` | Seluruh kolom PRD 9.1 + `featured_until`, `views_count`, `apply_instructions`, `rejection_reason`, `softDeletes` | Unique `slug`, FK `company_id`/`category_id`/`district_id`/`created_by`, composite `(status, expires_at, is_featured, is_verified, published_at)`, index `source_hash` & `featured_until` |
| `packages` | `id`, `name`, `slug`, `price`, `duration_days`, `is_featured`, `priority_level`, `social_promo`, `features` (json), `is_active` | Unique `slug` |
| `employer_orders` | Seluruh kolom PRD + `invoice_number`, `admin_notes`, `paid_at` | Unique `tracking_code` (`KJ-YYYY-NNNNN`), unique `invoice_number`, FK `company_id`/`job_id`/`package_id` |
| `payments` | Seluruh kolom PRD + `idempotency_key`, `payment_method`, `expires_at`, `callback_payload` (json) | Unique `idempotency_key`, index `(order_type, order_id)`, index `gateway_reference` |
| `cv_generations` | Seluruh kolom PRD + `tracking_code`, `input_mode`, `manual_input_payload` (`encrypted:array`), `ai_provider`, `error_message`, `processed_at` | Unique `tracking_code`, FK `job_id` nullable |
| `job_reports` | Seluruh kolom PRD + `reporter_ip_hash` | FK `job_id`, index `reporter_ip_hash` & `status` |
| `sponsors` | `id`, `name`, `description`, `logo`, `banner`, `destination_url`, `placement`, `start_at`, `end_at`, `price`, `status` | Index `(placement, status, start_at, end_at)`; satu sponsor aktif ditampilkan untuk setiap rail |
| `ai_ingestions` | Seluruh kolom PRD + `duplicate_job_id`, `scam_risk_level`, `created_job_id`, `source_hash` | FK `duplicate_job_id`, `created_job_id`, `reviewed_by` |
| `audit_logs` | `id`, `user_id`, `action`, `model_type`, `model_id`, `old_values` (json), `new_values` (json), `ip_address` | Index `(model_type, model_id)` & `user_id` |

### C. 4 Tabel Pendukung

| Tabel | Fungsi | Kolom Kunci |
|---|---|---|
| `settings` | Konfigurasi dinamis aplikasi (`cv_price`, SEO, kontak, URL partner) | `key` (unique), `value`, `group`, `type` |
| `job_events` | Analitik klik per kanal & tayangan halaman detail tanpa PII | `job_id`, `event_type` (`view`/`apply_whatsapp`/`apply_email`/`apply_external`), `ip_hash`, `user_agent_hash`, `created_at` |
| `search_logs` | Pencatatan kata kunci dan kombinasi filter pencarian | `query`, `filters` (json), `results_count`, `created_at` |
| `ai_usage_logs` | Pemantauan performa, token, error code, dan biaya AI tanpa teks CV | `feature`, `provider`, `model`, `prompt_version`, `status`, `input_tokens`, `output_tokens`, `estimated_cost_usd`, `duration_ms`, `error_code` |

---

## 4. Kontrak Service Layer

- **AI Layer (`app/Services/Ai/`):** Semua provider (`GeminiProvider`, `GroqProvider`, `ClaudeProvider`, `MockAiProvider`) mengimplementasikan `AiProviderInterface`. `AiManager` mengatur timeout 60 detik, retry maks 2 kali untuk kegagalan jaringan/5xx, fallback provider opsional, validasi schema JSON di PHP, dan pencatatan ke `ai_usage_logs`. Prompt dipisahkan per versi di `app/Services/Ai/Prompts/*_v1`.
- **Payment Layer (`app/Services/Payment/`):** Semua driver (`MidtransService`, `XenditService`, `TripayService`, `MockPaymentService`) mengimplementasikan `PaymentGatewayInterface`. `PaymentWebhookController` memverifikasi signature, mengunci baris payment dengan `lockForUpdate()`, memvalidasi kecocokan nominal, menjaga idempotency, lalu mendelegasikan pemenuhan ke `PaymentFulfillmentService`.
- **Job Domain (`app/Services/Job/`):**
  - `JobSearchService`: menyusun query filter 7 parameter + default sorting (`featured`, `verified`, `published_at`).
  - `JobPublishingService`: mengelola transisi status dan menulis `audit_logs`.
  - `JobExpiryService`: menonaktifkan lowongan dan status featured yang lewat batas waktu tanpa menghapus URL.
  - `JobDuplicateService`: menghasilkan SHA-256 hash ternormalisasi (`company_name`, `job_title`, `district`, `source_url`).
  - `JobSeoService`: menyusun meta, Open Graph, `BreadcrumbList`, dan `JobPosting` JSON-LD (hanya untuk lowongan aktif).
- **Dokumen & PDF (`app/Services/Pdf/`):** `CvTextExtractorService` (PDF + DOCX anti-XXE), `CvPdfService` (layout 1 kolom ATS ke disk `private_cv`), dan `InvoicePdfService`.
- **Audit & Analitik:** `AuditLogService` (dengan filter field sensitif) dan `AnalyticsService`.

---

## 5. Runtime Shared Hosting & Jadwal Cron

Pada produksi Hostinger, hanya satu cron cPanel dijalankan setiap menit:

```bash
* * * * * /opt/alt/php84/usr/bin/php /home/USER/kerjajambi/artisan schedule:run >> /dev/null 2>&1
```

`routes/console.php` menjadwalkan 6 tugas berikut (zona waktu `Asia/Jakarta`):

| Tugas | Command | Frekuensi | Pengaman |
|---|---|---|---|
| Kedaluwarsa lowongan | `jobs:expire` | Harian (`00:15`) | `withoutOverlapping()` |
| Kedaluwarsa paket featured | `jobs:expire-featured` | Harian (`00:25`) | `withoutOverlapping()` |
| Hapus file CV & payload expired | `cv:purge-expired` | Setiap jam | `withoutOverlapping()` |
| Bersihkan file upload sementara | `files:clean-temp` | Harian (`02:00`) | `withoutOverlapping()` |
| Proses antrean CV Tailor | `queue:work --stop-when-empty --max-time=50 --tries=3` | Setiap menit | `withoutOverlapping(2)` |
| Cek transaksi pending gateway | `payments:check-pending` | Setiap 15 menit | `withoutOverlapping()` |
