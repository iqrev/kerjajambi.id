# PRD — KERJAMBI
## Portal Lowongan Kerja Lokal & AI Career Assistant

**Document Version:** 2.0 — Expanded MVP Specification  
**Product Name:** KerjaJambi  
**Product Type:** Local Job Marketplace & Career Assistant  
**Target Market:** Kota Jambi dan Area Penyangga  
**Owner:** PT Swarnatech Solutions Indonesia  
**Target Environment:** Shared Hosting (Hostinger / cPanel)  
**Primary Language:** Bahasa Indonesia  
**Document Audience:** AI Coding Agent, Developer, Product Owner

---

# 1. PRODUCT OVERVIEW

## 1.1 Executive Summary

KerjaJambi merupakan platform pencarian lowongan kerja lokal yang menghubungkan pencari kerja dengan perusahaan, UMKM, dan pemilik usaha di Kota Jambi serta wilayah sekitarnya.

Platform ini berfokus pada penyediaan informasi lowongan kerja yang terstruktur, mudah dicari, relevan, dan telah melalui proses moderasi.

KerjaJambi juga menyediakan fitur AI Career Assistant untuk membantu pencari kerja mempersiapkan lamaran pekerjaan, menyusun pesan profesional, dan menyesuaikan CV dengan kebutuhan posisi yang dilamar.

Dari sisi perusahaan, KerjaJambi menyediakan layanan pemasangan lowongan kerja mandiri tanpa proses registrasi yang rumit.

## 1.2 Problem Statement

Terdapat tiga permasalahan utama:

1. Informasi lowongan kerja lokal tersebar di Instagram, WhatsApp, Facebook, dan berbagai website dengan format yang tidak seragam.
2. Informasi lowongan yang sudah kedaluwarsa masih beredar dan sulit diverifikasi.
3. Pencari kerja membutuhkan bantuan dalam mempersiapkan lamaran, sedangkan UMKM membutuhkan cara sederhana untuk mempublikasikan lowongan.

## 1.3 Product Vision

Menjadi direktori lowongan kerja lokal paling praktis dan terpercaya di Jambi.

## 1.4 Product Positioning

KerjaJambi bukan sekadar portal lowongan kerja.

KerjaJambi menggabungkan:

- Job Discovery: pencarian lowongan terstruktur.
- Job Verification: kurasi dan verifikasi informasi.
- AI Career Assistant: bantuan persiapan melamar pekerjaan.
- Employer Self-Service: pemasangan lowongan mandiri.
- Local Business Ecosystem: integrasi layanan pendukung pencari kerja dan UMKM.

## 1.5 Target Audience

### A. Job Seeker

- Fresh graduate.
- Siswa SMA/SMK dan mahasiswa.
- Pencari kerja berpengalaman.
- Pekerja part-time dan freelance.
- Masyarakat Kota Jambi yang mencari pekerjaan lokal.

### B. Employer

- UMKM.
- Toko retail.
- Restoran dan kafe.
- Perusahaan lokal.
- Lembaga pendidikan.
- Perusahaan jasa dan distribusi.

---

# 2. PRODUCT SCOPE

## 2.1 MVP — Phase 1

Fitur yang wajib tersedia saat peluncuran:

| Modul | Fitur |
|---|---|
| Job Directory | Daftar dan pencarian lowongan |
| Job Filter | Filter lokasi, kategori, pendidikan, tipe kerja |
| Job Detail | Informasi lengkap lowongan |
| Job Application | Link WhatsApp, email, dan website |
| Application Assistant | Generator pesan lamaran |
| AI CV Tailor | Penyesuaian CV terhadap lowongan |
| Employer Portal | Form pemasangan lowongan |
| Order Tracking | Pelacakan status pemasangan |
| AI Smart Ingest | Ekstraksi informasi lowongan |
| Moderation | Verifikasi dan publikasi lowongan |
| Payment | Pembayaran paket premium |
| Reports | Pelaporan lowongan bermasalah |
| Sponsor | Banner sponsor lokal |
| SEO | Optimasi halaman dan structured data |

## 2.2 Out of Scope — MVP

Fitur berikut tidak perlu dibuat pada versi pertama:

- Mobile application Android/iOS.
- Chat realtime antara perusahaan dan pelamar.
- Sistem login wajib bagi pencari kerja.
- Sistem ATS perusahaan yang kompleks.
- Dashboard HR perusahaan.
- Scraping otomatis Instagram/Facebook.
- Sistem rekomendasi pekerjaan berbasis machine learning.
- Sistem pengiriman lamaran langsung melalui platform.
- AdSense integration.
- Social networking atau komunitas pencari kerja.

**Prinsip:** Jangan membangun fitur yang belum diperlukan untuk memvalidasi kebutuhan pasar.

---

# 3. TECHNICAL ARCHITECTURE

## 3.1 Technology Stack

Coding agent wajib mengikuti stack berikut.

| Layer | Technology |
|---|---|
| Backend | Laravel 12 / versi kompatibel |
| Language | PHP 8.2+ |
| Frontend | Livewire 3 |
| JavaScript | Alpine.js |
| CSS | Tailwind CSS v4 |
| Admin | Filament |
| Database | MySQL 8 / MariaDB |
| Queue | Laravel Database Queue |
| Scheduler | cPanel Cron |
| PDF | Laravel DomPDF |
| AI | Gemini / Groq / Claude API |
| Payment | Midtrans / Xendit / Tripay |
| Storage | Laravel Filesystem |
| Deployment | Shared Hosting |

Versi dependency harus dikunci dalam Composer dan npm lockfile setelah kompatibilitas diverifikasi.

## 3.2 Architecture Principles

1. Monolithic Laravel Architecture.
2. Server-rendered pages.
3. Mobile-first frontend.
4. Modular service architecture.
5. Minimal JavaScript dependencies.
6. Database-driven configuration.
7. No Redis dependency.
8. No long-running background process.
9. SEO-friendly URL structure.
10. Shared hosting compatibility.

## 3.3 Application Structure

Gunakan pemisahan tanggung jawab berikut:

```text
app/
├── Models/
│   ├── Job.php
│   ├── Company.php
│   ├── JobCategory.php
│   ├── District.php
│   ├── EmployerOrder.php
│   ├── Payment.php
│   ├── CvGeneration.php
│   ├── JobReport.php
│   ├── Sponsor.php
│   └── AiIngestion.php
│
├── Services/
│   ├── Ai/
│   │   ├── AiProviderInterface.php
│   │   ├── GeminiProvider.php
│   │   ├── GroqProvider.php
│   │   ├── ClaudeProvider.php
│   │   ├── JobExtractionService.php
│   │   └── CvTailorService.php
│   │
│   ├── Payment/
│   │   ├── PaymentGatewayInterface.php
│   │   ├── MidtransService.php
│   │   ├── XenditService.php
│   │   └── TripayService.php
│   │
│   ├── Job/
│   │   ├── JobPublishingService.php
│   │   ├── JobExpiryService.php
│   │   └── JobDuplicateService.php
│   │
│   └── Pdf/
│       └── CvPdfService.php
│
├── Livewire/
│   ├── Jobs/
│   ├── Employer/
│   ├── Career/
│   └── Components/
│
└── Filament/
    ├── Resources/
    ├── Pages/
    └── Widgets/
```

Coding agent boleh menyesuaikan struktur direktori selama prinsip modularitas tetap dipertahankan.

---

# 4. USER ROLES & PERMISSIONS

## 4.1 Guest / Job Seeker

Tidak wajib memiliki akun.

Hak akses:

- Melihat lowongan aktif.
- Mencari dan memfilter lowongan.
- Melihat detail lowongan.
- Membuat pesan lamaran.
- Menggunakan AI CV Tailor.
- Melaporkan lowongan.
- Mengakses halaman informasi karier.

## 4.2 Employer

Tidak wajib membuat akun.

Hak akses:

- Mengirim lowongan melalui form.
- Memilih paket pemasangan.
- Melakukan pembayaran.
- Mendapatkan kode tracking.
- Melihat status pengajuan.
- Mengakses invoice.
- Memeriksa status publikasi.

## 4.3 Administrator

Mengelola seluruh sistem melalui Filament Admin.

Hak akses:

- Mengelola lowongan.
- Memverifikasi perusahaan.
- Memproses pengajuan.
- Mengelola AI Smart Ingest.
- Mengelola pembayaran.
- Mengelola sponsor.
- Mengelola kategori dan kecamatan.
- Mengelola laporan.
- Mengatur harga layanan.
- Melihat statistik.
- Mengekspor konten promosi.

## 4.4 Moderator

Role opsional dengan izin terbatas.

- Memeriksa lowongan.
- Memproses laporan.
- Mengedit informasi lowongan.
- Tidak dapat mengubah konfigurasi sistem dan pembayaran.

---

# 5. INFORMATION ARCHITECTURE

## 5.1 Public Website Sitemap

```text
/
├── /loker
│   ├── /loker/{slug}
│   └── /loker/kategori/{slug}
│
├── /pasang-loker
│   ├── /pasang-loker/sukses
│   └── /tracking/{code}
│
├── /cek-cv
│   ├── /cek-cv/checkout
│   └── /cek-cv/status/{code}
│
├── /tentang-kami
├── /panduan-melamar
├── /tips-karier
├── /kebijakan-privasi
├── /syarat-ketentuan
└── /kontak
```

## 5.2 Primary Navigation

Navigasi utama:

- Beranda
- Cari Loker
- Pasang Loker
- Cek CV

Pada mobile, gunakan navigasi yang ringkas. Hindari terlalu banyak menu sekaligus.

## 5.3 URL Convention

Contoh:

```text
/
 /loker
 /loker/admin-operasional-pt-contoh
 /loker?district=jambi-selatan
 /loker?category=fnb
 /pasang-loker
 /tracking/KJ-2026-00001
 /cek-cv
```

Gunakan slug yang SEO-friendly dan konsisten.

---

# 6. FUNCTIONAL REQUIREMENTS

## FR-01 — Homepage & Job Directory

Route: `/`

### Objective

Membantu pencari kerja menemukan lowongan dengan cepat tanpa harus membaca poster satu per satu.

### Homepage Structure

Urutan komponen:

1. Header dan navigasi.
2. Search section.
3. Quick category filters.
4. Featured jobs.
5. Latest jobs.
6. Local career information.
7. Sponsor placement.
8. Footer.

### Search Section

Input:

- Kata kunci pekerjaan.
- Lokasi atau kecamatan.

CTA: Cari Lowongan.

### Quick Category

Kategori yang ditampilkan:

- F&B / Kafe.
- Admin.
- Retail.
- Gudang / Kurir.
- Kreatif / Konten.
- Magang.
- Part-Time.
- IT / Teknologi.

### Job Listing Card

Setiap kartu lowongan menampilkan:

- Logo perusahaan atau placeholder.
- Nama posisi.
- Nama perusahaan.
- Lokasi.
- Jenis pekerjaan.
- Informasi gaji jika tersedia.
- Badge Featured jika aktif.
- Badge Terverifikasi jika aktif.
- Tanggal publikasi.

Jangan memenuhi kartu dengan seluruh metadata lowongan.

Informasi lengkap hanya muncul di halaman detail.

### Sorting

Default:

1. Featured.
2. Verified.
3. Published terbaru.

### Filtering

Parameter URL:

| Parameter | Fungsi |
|---|---|
| q | Kata kunci |
| district | Kecamatan |
| category | Kategori |
| education | Pendidikan |
| job_type | Jenis pekerjaan |
| salary_disclosed | Transparansi gaji |
| sort | Urutan |

Pagination: 15 lowongan per halaman.

### Empty State

Jika tidak ada hasil:

"Belum ada lowongan yang sesuai dengan pencarianmu."

CTA: Hapus Filter.

### Acceptance Criteria

- Hanya menampilkan lowongan aktif.
- Filter dapat dikombinasikan.
- Filter tersimpan dalam query string.
- Pagination tidak menghilangkan filter.
- Halaman tetap dapat diakses tanpa JavaScript.
- Tidak menampilkan informasi gaji yang tidak tersedia.

---

## FR-02 — Job Detail

Route: `/loker/{slug}`

### Objective

Memberikan informasi pekerjaan yang lengkap dan transparan.

### Content Structure

**A. Job Header**

- Nama posisi.
- Nama perusahaan.
- Lokasi.
- Badge status.
- Tanggal publikasi.

**B. Job Information**

- Kategori.
- Pendidikan minimal.
- Tipe pekerjaan.
- Sistem kerja.
- Jam kerja / shift.
- Rentang gaji.
- Batas lamaran.

**C. Job Description**

- Deskripsi pekerjaan.
- Tanggung jawab.
- Kualifikasi.
- Persyaratan tambahan.

**D. Company Information**

- Nama perusahaan.
- Alamat.
- Deskripsi perusahaan.
- Website atau media sosial.
- Status verifikasi.

**E. Source & Verification**

- Sumber informasi.
- Link sumber asli.
- Tanggal verifikasi terakhir.

**F. Anti-Scam Notice**

"KerjaJambi tidak pernah meminta biaya kepada pencari kerja untuk melamar lowongan. Waspadai pihak yang meminta transfer uang dengan alasan administrasi atau seleksi."

### Application Action

Metode lamaran:

- WhatsApp.
- Email.
- External URL.

Tombol utama: Lamar Sekarang.

Tombol tambahan:

- Buat Pesan Lamaran.
- Sesuaikan CV.
- Laporkan Loker.

### Expired Job

Jika lowongan kedaluwarsa:

- Tampilkan badge Kedaluwarsa.
- Nonaktifkan tombol lamaran.
- Tampilkan informasi penutupan.
- Tampilkan tiga lowongan alternatif.

Jangan menghapus halaman yang sudah terindeks Google hanya karena kedaluwarsa.

### Acceptance Criteria

- Informasi harus berasal dari database.
- Tidak boleh ada asumsi gaji.
- Link eksternal aman.
- Klik lamaran tercatat.
- Lowongan kedaluwarsa tidak dapat dilamar melalui CTA utama.

---

## FR-03 — AI Smart Ingest

Module: Filament Admin.

### Objective

Mempercepat proses input lowongan dari poster, caption, dan pengumuman.

### Input Methods

1. Paste teks.
2. Upload gambar.
3. Input URL sumber.

Format gambar:

- JPG.
- JPEG.
- PNG.
- WebP.
- Maksimum 3 MB.

### AI Extraction

AI harus menghasilkan JSON terstruktur sesuai schema database.

Data yang diekstrak:

- Company name.
- Job title.
- Job category.
- District.
- Address.
- Salary.
- Education.
- Job type.
- Working hours.
- Job description.
- Requirements.
- Application method.
- Application contact.
- Application deadline.
- Source URL.

### Scam Risk Detection

AI menghasilkan:

- Risk score: 0–100.
- Risk level.
- Risk notes.

Klasifikasi:

| Score | Risk Level |
|---|---|
| 0–29 | Low |
| 30–59 | Medium |
| 60–79 | High |
| 80–100 | Critical |

Risk score hanya alat bantu moderasi, bukan keputusan otomatis bahwa suatu perusahaan melakukan penipuan.

### Workflow

```text
Admin Input
    ↓
AI Extraction
    ↓
JSON Validation
    ↓
Duplicate Detection
    ↓
Risk Analysis
    ↓
Pending Review
    ↓
Human Moderation
    ↓
Approve / Reject
    ↓
Published
```

### Important Rules

- AI tidak boleh memublikasikan lowongan secara otomatis.
- Semua hasil masuk `pending_review`.
- Data yang tidak diketahui harus bernilai null.
- AI tidak boleh mengarang gaji, alamat, atau kontak.
- Admin dapat mengubah seluruh hasil ekstraksi.
- Simpan original source untuk audit.

### Duplicate Detection

Gunakan SHA-256 dari data yang dinormalisasi.

Periksa kombinasi:

- Company name.
- Job title.
- District.
- Source URL.

Jika ditemukan duplikat, tampilkan peringatan kepada admin.

---

## FR-04 — Application Message Generator

Route: Modal pada halaman detail lowongan.

### Objective

Membantu pencari kerja menyusun pesan lamaran profesional.

### Input

- Nama lengkap.
- Pendidikan terakhir.
- Pengalaman singkat.
- Pilihan format:
  - WhatsApp — Santai Sopan.
  - Email — Formal.

### Output

Pesan harus menyesuaikan:

- Nama pelamar.
- Posisi yang dilamar.
- Nama perusahaan.
- Pendidikan.
- Pengalaman.

### Example

"Selamat pagi, Bapak/Ibu HRD.

Perkenalkan, saya [Nama]. Saya ingin mengajukan lamaran untuk posisi [Posisi] di [Perusahaan].

Saya memiliki latar belakang pendidikan [Pendidikan] dan pengalaman [Pengalaman].

Besar harapan saya untuk mendapatkan kesempatan mengikuti proses seleksi.

Terima kasih atas waktu dan perhatiannya."

### Actions

- Salin Teks.
- Buka WhatsApp.
- Buat Ulang.

Untuk format email, sediakan subject dan body terpisah.

### Technical Requirements

- Maksimum 5 generasi per IP per 10 menit.
- Cache-based rate limiting.
- Validasi input.
- Escape seluruh output.
- AI hanya boleh mengisi informasi berdasarkan data yang tersedia.

---

## FR-05 — AI CV ATS Tailor

Route: `/cek-cv`

### Objective

Membantu pencari kerja menyesuaikan CV dengan persyaratan lowongan tertentu.

### Pricing

Rp15.000 per generasi.

Harga harus dapat diubah melalui Admin Panel.

### Input Methods

**Option A — Upload CV**

- PDF.
- DOCX.
- Maksimum 2 MB.

**Option B — Manual Input**

- Nama.
- Pendidikan.
- Pengalaman.
- Skill.
- Organisasi.
- Sertifikasi.
- Informasi tambahan.

### Required Contact

- Nama lengkap.
- Email.
- Nomor WhatsApp.

### Privacy Consent

Checkbox wajib:

"Saya menyetujui pemrosesan data CV menggunakan layanan AI dan memahami bahwa dokumen serta data pribadi saya akan dihapus otomatis sesuai kebijakan retensi KerjaJambi."

### Transaction Workflow

```text
User Opens CV Tailor
        ↓
Select Job (Optional)
        ↓
Upload CV / Manual Input
        ↓
Contact Information
        ↓
Privacy Consent
        ↓
Create Order
        ↓
Payment Gateway
        ↓
Webhook Confirmation
        ↓
Queue AI Processing
        ↓
Validate AI Output
        ↓
Generate PDF
        ↓
Notify User
        ↓
Download Signed URL
```

### AI Processing

AI harus:

1. Membaca CV asli.
2. Mengidentifikasi informasi pendidikan.
3. Mengidentifikasi pengalaman kerja.
4. Mengidentifikasi keterampilan.
5. Menganalisis persyaratan lowongan.
6. Menyesuaikan susunan dan relevansi informasi.
7. Menghasilkan CV yang lebih ATS-friendly.

### Strict AI Rules

- Dilarang mengarang pengalaman kerja.
- Dilarang menambahkan sertifikasi yang tidak dimiliki.
- Dilarang mengubah riwayat pendidikan.
- Dilarang membuat pencapaian palsu.
- Informasi yang tidak tersedia tidak boleh diasumsikan.
- Pertahankan fakta dan identitas pengguna.

### PDF Output

Gunakan layout sederhana:

- Nama dan kontak.
- Professional Summary.
- Work Experience.
- Education.
- Skills.
- Certifications.
- Organization / Projects.

CV harus menggunakan format satu kolom, tanpa grafik kemampuan, tabel kompleks, atau elemen dekoratif yang mengganggu pembacaan ATS.

### Payment Rules

- Harga tersimpan pada saat order dibuat.
- Payment callback harus idempotent.
- Jangan memproses AI sebelum pembayaran terkonfirmasi.
- Order yang gagal tidak boleh menghasilkan dokumen berbayar.
- Status pembayaran harus diverifikasi melalui gateway.
- Jangan mempercayai redirect browser sebagai bukti pembayaran.

### Download

- Signed URL.
- Masa berlaku 24 jam.
- Tidak dapat diakses secara publik.
- Dokumen disimpan pada private storage.

### Data Retention

- CV asli: maksimum 24 jam.
- File hasil: sesuai masa akses layanan, maksimum 24 jam setelah proses selesai.
- Informasi transaksi: mengikuti kebutuhan pencatatan dan kewajiban hukum.
- Jangan menyimpan isi CV dalam log aplikasi.

---

## FR-06 — Employer Self-Service

Route: `/pasang-loker`

### Objective

Memungkinkan UMKM dan perusahaan memublikasikan lowongan tanpa harus menghubungi admin secara manual.

### Form Sections

**A. Company Information**

- Nama perusahaan.
- Logo.
- Alamat.
- Kecamatan.
- Nomor WhatsApp.
- Email.
- Website / Instagram.

**B. Job Information**

- Nama posisi.
- Kategori.
- Jumlah tenaga kerja.
- Deskripsi.
- Tanggung jawab.
- Kualifikasi.
- Pendidikan minimal.
- Tipe pekerjaan.
- Sistem kerja.
- Jam kerja.
- Gaji.
- Batas lamaran.

**C. Application Information**

- Metode lamaran.
- Nomor WhatsApp / email / URL.
- Instruksi tambahan.

**D. Package Selection**

- Basic.
- Premium.
- Pro.

**E. Contact & Consent**

- Nama pengirim.
- Email.
- Nomor WhatsApp.
- Persetujuan ketentuan layanan.

### Posting Workflow

```text
Employer Opens Form
        ↓
Fill Job Information
        ↓
Select Package
        ↓
Submit
        ↓
Generate Tracking Code
        ↓
Admin Review
        ↓
Payment Verification (If Paid)
        ↓
Approval
        ↓
Published
```

### Default Rule

Lowongan tidak langsung dipublikasikan setelah form dikirim.

Semua lowongan harus melewati proses moderasi.

### Tracking Page

Route: `/tracking/{code}`

Menampilkan:

- Kode pengajuan.
- Nama perusahaan.
- Posisi.
- Tanggal pengajuan.
- Status pembayaran.
- Status moderasi.
- Catatan admin.
- Link invoice.

Jangan menampilkan data pribadi sensitif.

---

## FR-07 — Featured Job & Package Management

### Default Packages

| Feature | Basic | Premium | Pro |
|---|---:|---:|---:|
| Harga | Rp50.000 | Rp70.000 | Rp150.000 |
| Publikasi | Ya | Ya | Ya |
| Featured | Tidak | Ya | Ya |
| Prioritas | Normal | Tinggi | Tertinggi |
| Durasi | 30 hari | 30 hari | 30 hari |
| Promosi Sosmed | Tidak | Opsional | Sesuai konfigurasi |

Seluruh harga, fasilitas, dan durasi harus dapat dikelola dari admin.

### Rules

- Featured berdasarkan masa aktif paket.
- Featured berakhir otomatis.
- Pembayaran tidak otomatis menjamin publikasi.
- Admin tetap memiliki hak moderasi.
- Paket dapat diaktifkan/nonaktifkan.

---

## FR-08 — Payment Gateway

### Supported Providers

- Midtrans.
- Xendit.
- Tripay.

Gunakan modular payment driver.

### Payment Methods

- QRIS.
- Virtual Account.
- E-Wallet.

### Payment Status

- Pending.
- Paid.
- Failed.
- Expired.
- Refunded.

### Security

- Signature verification.
- Idempotency.
- Webhook logging.
- Transaction reference.
- Duplicate callback protection.

Jangan pernah mempercayai nominal pembayaran dari frontend.

---

## FR-09 — Job Reporting

### Objective

Memungkinkan komunitas membantu menjaga kualitas informasi.

### Report Categories

1. Lowongan sudah tutup.
2. Informasi tidak sesuai.
3. Nomor kontak tidak valid.
4. Indikasi penipuan.
5. Perusahaan tidak ditemukan.
6. Lainnya.

### Form

- Kategori laporan.
- Keterangan.
- Email/WhatsApp (opsional).

### Workflow

```text
User Submits Report
        ↓
Store Report
        ↓
Admin Notification
        ↓
Admin Review
        ↓
Resolve / Reject
```

### Rules

- Rate limit per IP.
- Tidak menampilkan identitas pelapor.
- Laporan tidak otomatis menghapus lowongan.
- Admin dapat menonaktifkan lowongan sementara jika ditemukan indikasi risiko serius.

---

## FR-10 — Job Expiration Management

Setiap lowongan memiliki `expires_at`.

Scheduler harus:

- Memeriksa lowongan kedaluwarsa.
- Mengubah status menjadi expired.
- Menonaktifkan CTA lamaran.
- Mengakhiri featured placement.
- Mempertahankan halaman publik untuk SEO.

Frekuensi: setiap hari.

Gunakan Laravel Scheduler melalui cron cPanel.

---

## FR-11 — Sponsor & Ecosystem Integration

### Sponsor Banner

Slot sponsor:

- Homepage.
- Job listing.
- Job detail.
- Career information.
- Homepage left and right rails, sticky on desktop screens 1600 px and wider.

Data sponsor:

- Nama sponsor.
- Deskripsi sponsor atau partner.
- Logo.
- Banner.
- Destination URL.
- Placement.
- Start date.
- End date.
- Status.

Placement Career information digunakan untuk kartu Partner pada halaman Panduan Melamar. Tampilkan maksimal satu data aktif. Jika tidak ada data sponsor atau partner aktif pada placement tersebut, tampilkan CTA kerja sama.

Banner bawah Beranda menggunakan ruang hingga 1600 x 200 px.

Placement rail kiri dan kanan masing-masing menampilkan maksimal satu sponsor aktif ukuran 160 x 600 px. Kedua rail tetap terlihat saat pengguna menggulir halaman Beranda dan tidak tampil pada layar di bawah 1600 px.

Admin mengelola rail kiri dan kanan melalui panel terpisah pada dashboard. Setiap panel dapat memiliki sponsor, banner, URL tujuan, jadwal, dan status penayangan sendiri.

### Ecosystem Integration

Integrasi harus bersifat kontekstual dan tidak mengganggu pengalaman pengguna.

**WebsiteJambi**

Target: Pemilik usaha yang membutuhkan website dan digitalisasi.

**Amerta Photography**

Target: Pencari kerja yang membutuhkan foto lamaran dan pasfoto.

**Manokos**

Target: Pencari kerja atau mahasiswa yang mencari hunian di area Mendalo.

### Important UI Rules

- Maksimal satu promosi kontekstual pada satu area konten.
- Tidak menggunakan popup otomatis.
- Tidak menutupi informasi pekerjaan.
- Beri label Sponsor atau Partner.
- Tidak mengganggu CTA utama.

---

## FR-12 — Admin Dashboard

Gunakan Filament Admin.

Admin dapat mengaktifkan atau mematikan mode maintenance. Saat aktif, halaman publik mengembalikan HTTP 503 dan panel admin tetap bisa digunakan. Webhook pembayaran tetap menerima callback.

### Dashboard Widgets

- Total lowongan aktif.
- Lowongan pending review.
- Lowongan expired.
- Total perusahaan.
- Pengajuan pemasangan.
- Total transaksi.
- Revenue.
- Laporan belum diproses.
- AI CV generation.

### Admin Modules

1. Job Management.
2. Company Management.
3. Category Management.
4. District Management.
5. AI Smart Ingest.
6. Job Moderation.
7. Employer Orders.
8. Payments.
9. CV Generations.
10. Job Reports.
11. Sponsor Management.
12. Pricing Management.
13. SEO Settings.
14. System Settings.
15. Admin Users & Roles.

### Moderation Actions

- Approve & Publish.
- Edit & Publish.
- Reject.
- Mark as Verified.
- Mark as Featured.
- Mark as Urgent.
- Mark as Expired.

Setiap tindakan moderasi harus tercatat dalam audit log.

---

# 7. UI/UX DESIGN SYSTEM

## 7.1 Design Direction

**Design Style: Clean Minimalist Job Portal**

Referensi pendekatan desain:

- Struktur informasi seperti portal pekerjaan profesional.
- Tampilan sederhana seperti direktori bisnis modern.
- Navigasi ringkas seperti SaaS dashboard.
- Konten menjadi elemen visual utama.

Hindari tampilan seperti marketplace penuh promosi.

## 7.2 Color Palette

Gunakan palet warna netral.

| Token | Color | Usage |
|---|---|---|
| Primary | #2563EB | CTA dan link utama |
| Primary Hover | #1D4ED8 | Hover |
| Background | #FFFFFF | Background utama |
| Surface | #F8FAFC | Section dan card |
| Border | #E2E8F0 | Border |
| Text Primary | #0F172A | Judul |
| Text Secondary | #64748B | Deskripsi |
| Success | #16A34A | Status berhasil |
| Warning | #D97706 | Peringatan |
| Danger | #DC2626 | Error dan risiko |

Warna status hanya digunakan pada elemen yang relevan.

Jangan membuat setiap kartu memiliki warna berbeda.

## 7.3 Typography

Gunakan font:

- Inter sebagai pilihan utama.
- Alternatif: Geist atau system sans-serif.

Hierarchy:

| Element | Size |
|---|---|
| H1 | 28–36px |
| H2 | 22–28px |
| H3 | 18–20px |
| Body | 14–16px |
| Caption | 12–13px |

Gunakan font weight secara konsisten.

Hindari terlalu banyak variasi ukuran dan ketebalan font.

## 7.4 Spacing

Gunakan sistem spacing berbasis 4px.

- 4px.
- 8px.
- 12px.
- 16px.
- 24px.
- 32px.
- 48px.
- 64px.

Gunakan whitespace yang cukup agar konten mudah dipindai.

## 7.5 Component Style

**Buttons**

- Border radius 8px.
- Tinggi standar 40–44px.
- Primary button menggunakan warna primer.
- Secondary button menggunakan outline atau neutral background.
- Tidak menggunakan gradient.

**Cards**

- Background putih.
- Border 1px solid neutral.
- Border radius 10–12px.
- Shadow sangat ringan atau tanpa shadow.
- Padding konsisten.

**Inputs**

- Border neutral.
- Tinggi 44px.
- Focus ring warna primer.
- Label jelas.
- Error message di bawah input.

**Badges**

Gunakan badge hanya untuk informasi penting:

- Verified.
- Featured.
- Urgent.
- Expired.
- Pending.

Jangan menggunakan badge untuk seluruh metadata pekerjaan.

## 7.6 Layout Rules

Desktop:

- Maximum content width: 1200px.
- Main content terpusat.
- Grid 2–3 kolom hanya jika relevan.
- Job detail menggunakan satu kolom utama dengan sidebar opsional.

Mobile:

- Single-column layout.
- Search full width.
- Filter menggunakan drawer atau bottom sheet.
- Job card full width.
- CTA utama mudah dijangkau.
- Sticky application bar hanya pada halaman detail.

## 7.7 Strict UI Restrictions

Coding agent DILARANG:

1. Menggunakan gradient background.
2. Menggunakan glassmorphism.
3. Membuat terlalu banyak card bertingkat.
4. Menggunakan animasi dekoratif berlebihan.
5. Menambahkan ilustrasi AI generik tanpa kebutuhan.
6. Menggunakan emoji sebagai pengganti icon UI.
7. Menggunakan warna terlalu banyak.
8. Membuat banner promosi lebih dominan dari lowongan.
9. Menggunakan typography yang tidak konsisten.
10. Menambahkan komponen hanya untuk mempercantik tampilan tanpa fungsi.

Gunakan icon library yang konsisten seperti Lucide.

Prioritaskan UI yang sederhana, profesional, dan cepat dipahami.

---

# 8. PAGE-BY-PAGE UI SPECIFICATION

## 8.1 Homepage

Urutan:

```text
HEADER
Logo KerjaJambi
Navigation
CTA Pasang Loker

HERO
Headline: Temukan Pekerjaan di Jambi
Description: Temukan peluang kerja terbaru...
Search Input
Location Filter
Search Button

QUICK CATEGORIES
Kategori pekerjaan

FEATURED JOBS
Daftar lowongan pilihan

LATEST JOBS
Daftar lowongan terbaru
Filter / Sort

CAREER INFORMATION
Panduan dan tips karier

SPONSOR
Slot sponsor opsional

FOOTER
Tentang
Kontak
Privasi
Syarat
```

Hero tidak perlu menggunakan ilustrasi besar atau background dekoratif.

Fokus pada search bar.

## 8.2 Job Listing

Layout:

```text
HEADER

PAGE TITLE
Lowongan Kerja di Jambi

SEARCH BAR

FILTER SECTION
Lokasi
Kategori
Pendidikan
Tipe kerja
Gaji transparan

RESULT COUNT
Menampilkan X lowongan

JOB LIST
Job Card
Job Card
Job Card

PAGINATION

FOOTER
```

Desktop boleh menggunakan sidebar filter.

Mobile menggunakan filter drawer.

## 8.3 Job Detail

Layout:

```text
HEADER

BREADCRUMB

JOB HEADER
Posisi
Perusahaan
Lokasi
Trust badges

JOB INFORMATION

JOB DESCRIPTION

REQUIREMENTS

COMPANY INFORMATION

SOURCE & VERIFICATION

RELATED JOBS

FOOTER

STICKY APPLICATION BAR (MOBILE)
```

Jangan meletakkan terlalu banyak CTA dengan bobot visual yang sama.

Prioritas:

1. Lamar Sekarang.
2. Buat Pesan Lamaran.
3. Sesuaikan CV.

Laporkan Loker menjadi action sekunder.

## 8.4 Employer Form

Gunakan multi-step form agar tidak terlalu panjang.

Step 1: Informasi perusahaan.

Step 2: Informasi lowongan.

Step 3: Informasi lamaran.

Step 4: Paket dan kontak.

Step 5: Review dan submit.

Persyaratan:

- Progress indicator sederhana.
- Validasi setiap step.
- Data tidak hilang saat kembali.
- Error ditampilkan dekat input.
- Preview sebelum submit.

## 8.5 CV Tailor

Tampilan:

```text
PAGE HEADER
Sesuaikan CV dengan Lowongan

SELECT JOB (OPTIONAL)

INPUT METHOD
Upload CV
Isi Data Manual

CONTACT INFORMATION

PRIVACY CONSENT

PRICE INFORMATION

PAYMENT CTA
```

Setelah pembayaran:

```text
PAYMENT STATUS

PROCESSING STATUS

DOWNLOAD CV

DOWNLOAD EXPIRATION
```

Jangan menggunakan dashboard kompleks untuk fitur yang hanya membutuhkan satu transaksi.

---

# 9. DATABASE DESIGN

Gunakan relasi database yang jelas dan foreign key.

## 9.1 Core Tables

### users

Admin dan moderator.

- id
- name
- email
- password
- role
- is_active
- timestamps

### companies

- id
- name
- slug
- logo
- description
- address
- district_id
- phone
- email
- website
- instagram
- verification_status
- timestamps

### districts

- id
- name
- slug
- city
- is_active
- timestamps

### job_categories

- id
- name
- slug
- is_active
- timestamps

### jobs

- id
- company_id
- category_id
- district_id
- title
- slug
- description
- responsibilities
- requirements
- education
- job_type
- work_system
- working_hours
- salary_min
- salary_max
- salary_disclosed
- address
- vacancies
- apply_method
- apply_contact
- apply_url
- source_url
- source_type
- source_hash
- status
- scam_risk_score
- scam_risk_notes
- is_verified
- is_featured
- is_urgent
- published_at
- expires_at
- verified_at
- apply_clicks
- created_by
- timestamps
- soft_deletes

### employer_orders

- id
- tracking_code
- company_id
- job_id
- package_id
- contact_name
- contact_email
- contact_phone
- total_amount
- payment_status
- moderation_status
- timestamps

### packages

- id
- name
- price
- duration_days
- is_featured
- features
- is_active
- timestamps

### payments

- id
- order_type
- order_id
- gateway
- gateway_reference
- amount
- status
- paid_at
- callback_payload
- timestamps

### cv_generations

- id
- job_id
- customer_name
- customer_email
- customer_phone
- original_file_path
- output_file_path
- amount
- payment_status
- processing_status
- privacy_consent_at
- download_expires_at
- data_expires_at
- timestamps

### job_reports

- id
- job_id
- category
- description
- reporter_contact
- status
- admin_notes
- resolved_at
- timestamps

### sponsors

- id
- name
- description
- logo
- banner
- destination_url
- placement
- start_at
- end_at
- price
- status
- timestamps

### ai_ingestions

- id
- input_type
- original_text
- original_file_path
- source_url
- extracted_data
- scam_risk_score
- scam_risk_notes
- processing_status
- reviewed_by
- reviewed_at
- timestamps

### audit_logs

- id
- user_id
- action
- model_type
- model_id
- old_values
- new_values
- ip_address
- timestamps

## 9.2 Database Rules

- Gunakan ENUM atau constrained string sesuai kebutuhan.
- Tambahkan index pada kolom pencarian.
- Gunakan unique index pada slug.
- Gunakan transaction database untuk operasi pembayaran.
- Gunakan foreign key.
- Gunakan soft delete untuk data yang membutuhkan pemulihan.
- Jangan menyimpan CV pada public disk.
- Jangan menyimpan informasi rahasia dalam log.

---

# 10. AI SERVICE SPECIFICATION

## 10.1 Provider Architecture

Semua provider harus menggunakan interface yang sama.

```php
interface AiProviderInterface
{
    public function generate(
        string $prompt,
        array $schema = []
    ): array;

    public function analyzeImage(
        string $imagePath,
        string $prompt,
        array $schema = []
    ): array;
}
```

Implementasi:

- GeminiProvider.
- GroqProvider.
- ClaudeProvider.

Provider dipilih melalui `.env`.

```env
AI_PROVIDER=gemini
AI_API_KEY=
AI_MODEL=
AI_TIMEOUT=60
```

## 10.2 AI Reliability

Wajib:

- Structured JSON output.
- PHP validation.
- Timeout.
- Retry terbatas.
- Error handling.
- Logging tanpa data sensitif.
- Token usage tracking jika tersedia.
- Fallback jika provider gagal.

AI tidak boleh langsung menyimpan hasil tanpa validasi.

## 10.3 AI Prompt Versioning

Setiap prompt penting harus memiliki versi.

Contoh:

- job_extraction_v1
- scam_detection_v1
- application_message_v1
- cv_tailor_v1

Hal ini memudahkan evaluasi dan perbaikan kualitas AI.

---

# 11. SECURITY & PRIVACY

## 11.1 Security Requirements

- Laravel CSRF protection.
- Input validation.
- Output escaping.
- Rate limiting.
- Secure file upload.
- MIME validation.
- File size validation.
- Signed URL.
- Admin authorization.
- Webhook signature verification.
- SQL injection prevention.
- XSS protection.
- HTTPS mandatory.
- Secure environment variables.

## 11.2 CV Security

CV merupakan data pribadi yang sensitif.

Ketentuan:

- Private storage.
- Tidak menggunakan public URL.
- Tidak dapat diakses melalui direct path.
- Signed URL dengan expiration.
- Automatic deletion.
- Tidak mengirim CV ke provider AI tanpa persetujuan pengguna.
- Gunakan kebijakan pemrosesan data sesuai UU Perlindungan Data Pribadi Indonesia.

## 11.3 File Upload Restrictions

CV:

- PDF / DOCX.
- Maksimum 2 MB.

Poster:

- JPG / JPEG / PNG / WebP.
- Maksimum 3 MB.

Validasi MIME harus dilakukan berdasarkan isi file, bukan hanya ekstensi.

## 11.4 Anti-Spam

- IP rate limiting.
- Honeypot pada form.
- CAPTCHA jika dibutuhkan.
- Duplicate submission detection.
- Submission cooldown.

---

# 12. SEO SPECIFICATION

## 12.1 Technical SEO

Setiap halaman harus memiliki:

- Unique title.
- Meta description.
- Canonical URL.
- Open Graph.
- Sitemap.
- Robots.txt.
- Breadcrumb.
- Semantic HTML.

## 12.2 Job Posting SEO

Gunakan JobPosting structured data sesuai dokumentasi Google.

Data wajib harus berasal dari database dan mengikuti ketentuan kelayakan Google.

Jangan menambahkan schema untuk lowongan yang sudah tidak memenuhi syarat tampil di Google Jobs.

Ketika lowongan kedaluwarsa:

- Perbarui status.
- Hapus atau perbarui JobPosting schema.
- Pertahankan halaman informasinya.
- Berikan rekomendasi lowongan lain.

## 12.3 Local SEO

Target keyword:

- Lowongan kerja Jambi.
- Loker Jambi terbaru.
- Lowongan kerja Kota Jambi.
- Loker SMA Jambi.
- Lowongan kerja part-time Jambi.
- Loker admin Jambi.
- Loker fresh graduate Jambi.
- Lowongan kerja Mendalo.

Buat halaman kategori yang memiliki konten dan manfaat nyata, bukan halaman filter kosong yang menghasilkan duplikasi SEO.

---

# 13. ANALYTICS & TRACKING

MVP harus mencatat aktivitas berikut:

### Job Analytics

- Job detail views.
- Apply button clicks.
- WhatsApp clicks.
- Email clicks.
- External URL clicks.
- Search queries.
- Filter usage.

### Employer Analytics

- Total submissions.
- Approved jobs.
- Rejected jobs.
- Paid orders.
- Revenue.

### AI Analytics

- Total generations.
- Provider usage.
- Success rate.
- Failure rate.
- Average processing time.
- Cost per generation.

Hindari mengumpulkan data pribadi yang tidak diperlukan.

---

# 14. PERFORMANCE REQUIREMENTS

Target:

| Metric | Target |
|---|---|
| Mobile Lighthouse Performance | ≥ 85 |
| SEO Score | ≥ 90 |
| Accessibility | ≥ 90 |
| Best Practices | ≥ 90 |
| Initial Page Load | < 3 seconds |
| Database Pagination | Server-side |
| Image Format | WebP where practical |

Angka di atas merupakan target pengujian, bukan jaminan hasil pada seluruh shared hosting.

Optimasi:

- Lazy loading.
- Image resizing.
- Database indexing.
- Query optimization.
- Cache configuration.
- Pagination.
- Asset minification.
- Avoid unnecessary JavaScript.
- Avoid loading all jobs at once.

---

# 15. SHARED HOSTING DEPLOYMENT

## 15.1 Hosting Constraints

Jangan mengasumsikan:

- Redis.
- Supervisor.
- Horizon.
- Persistent queue workers.
- Docker.
- Node.js production runtime.
- Long-running background processes.

## 15.2 Queue Processing

Gunakan database queue.

Cron dapat menjalankan:

```bash
php artisan schedule:run
```

Setiap menit.

Untuk queue, gunakan mekanisme batch processing yang kompatibel dengan cron:

```bash
php artisan queue:work \
  --stop-when-empty \
  --max-time=50 \
  --tries=3
```

Sesuaikan command dengan kemampuan hosting.

Jangan menjalankan worker yang terus-menerus di background.

## 15.3 Scheduler Tasks

| Task | Frequency |
|---|---|
| Expire Jobs | Daily |
| Expire Featured Packages | Daily |
| Delete Expired CV Files | Hourly |
| Clean Temporary Files | Daily |
| Process Queue | Every Minute |
| Check Pending Payments | According to gateway needs |

Jangan menghapus data transaksi yang wajib dipertahankan.

## 15.4 Deployment Checklist

- PHP version.
- Composer dependencies.
- Database migration.
- Environment configuration.
- Storage link.
- Private storage permission.
- Queue configuration.
- Scheduler configuration.
- HTTPS.
- Mail configuration.
- Payment webhook.
- AI API key.
- Backup configuration.

---

# 16. ENVIRONMENT CONFIGURATION

Contoh `.env`:

```env
APP_NAME=KerjaJambi
APP_ENV=production
APP_DEBUG=false
APP_URL=https://kerjajambi.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

QUEUE_CONNECTION=database
CACHE_STORE=database

AI_PROVIDER=gemini
AI_API_KEY=
AI_MODEL=

PAYMENT_PROVIDER=midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=

CV_PRICE=15000
CV_DOWNLOAD_EXPIRY=24
```

Nilai konfigurasi produksi harus disesuaikan dengan provider yang digunakan.

Jangan commit `.env` ke repository.

---

# 17. ACCEPTANCE CRITERIA

Sistem dinyatakan siap MVP apabila seluruh kondisi berikut terpenuhi.

## Public Website

- [ ] Homepage dapat diakses.
- [ ] Lowongan aktif tampil.
- [ ] Search berfungsi.
- [ ] Filter dapat dikombinasikan.
- [ ] Pagination berfungsi.
- [ ] Detail lowongan tampil lengkap.
- [ ] Lowongan expired tidak dapat dilamar.
- [ ] Mobile responsive.
- [ ] SEO metadata tersedia.

## AI Features

- [ ] AI Smart Ingest menghasilkan JSON valid.
- [ ] AI extraction masuk pending review.
- [ ] Duplicate detection berjalan.
- [ ] Scam risk assessment tersedia.
- [ ] Application message generator berfungsi.
- [ ] Rate limiting berjalan.
- [ ] CV Tailor menghasilkan PDF.
- [ ] AI tidak mengarang data CV.

## Employer

- [ ] Form pemasangan berfungsi.
- [ ] Tracking code dibuat.
- [ ] Invoice tersedia.
- [ ] Status pengajuan dapat dilihat.
- [ ] Lowongan tidak otomatis dipublikasikan.

## Payment

- [ ] Gateway dapat membuat transaksi.
- [ ] Webhook terverifikasi.
- [ ] Duplicate callback tidak menggandakan transaksi.
- [ ] Status pembayaran akurat.
- [ ] AI CV hanya diproses setelah pembayaran valid.

## Admin

- [ ] Admin dapat mengelola lowongan.
- [ ] Admin dapat melakukan moderasi.
- [ ] Admin dapat mengelola paket.
- [ ] Admin dapat mengelola sponsor.
- [ ] Admin dapat mengelola laporan.
- [ ] Admin dapat melihat statistik.

## Security

- [ ] CV tersimpan secara private.
- [ ] Signed URL berfungsi.
- [ ] File otomatis dihapus sesuai retensi.
- [ ] Rate limiting berjalan.
- [ ] Tidak ada credential pada repository.
- [ ] Admin authorization berjalan.

---

# 18. DEVELOPMENT ROADMAP

## Phase 1 — Foundation

- Laravel installation.
- Database architecture.
- Authentication admin.
- Filament installation.
- Design system.
- Responsive layout.
- Seed data kecamatan dan kategori.

## Phase 2 — Job Directory

- Homepage.
- Search.
- Filter.
- Job listing.
- Job detail.
- Job expiration.
- SEO.

## Phase 3 — Employer System

- Employer form.
- Package management.
- Tracking page.
- Invoice.
- Payment integration.
- Moderation workflow.

## Phase 4 — AI Features

- AI provider architecture.
- AI Smart Ingest.
- Application message generator.
- CV Tailor.
- PDF generation.
- Private file management.

## Phase 5 — Monetization & Admin

- Featured jobs.
- Sponsor management.
- Ecosystem banners.
- Analytics.
- Admin reports.

## Phase 6 — Testing & Deployment

- Functional testing.
- Security testing.
- Payment testing.
- Responsive testing.
- Performance testing.
- Shared hosting deployment.
- Production monitoring.

---

# 19. CODING AGENT IMPLEMENTATION RULES

Bagian ini merupakan instruksi wajib bagi AI Coding Agent.

## 19.1 General Rules

1. Ikuti PRD sebagai sumber utama kebutuhan produk.
2. Jangan mengubah technology stack tanpa persetujuan.
3. Prioritaskan implementasi MVP.
4. Jangan membuat fitur di luar scope.
5. Gunakan Laravel conventions.
6. Pisahkan business logic dari controller dan Livewire component.
7. Gunakan service class untuk integrasi eksternal.
8. Gunakan Form Request atau mekanisme validasi yang sesuai.
9. Gunakan database transaction untuk proses kritis.
10. Buat migration, model, factory, dan seeder secara konsisten.

## 19.2 UI Implementation Rules

1. Clean UI adalah prioritas utama.
2. Gunakan design token yang konsisten.
3. Jangan membuat UI yang terlalu ramai.
4. Jangan menambahkan komponen dekoratif yang tidak diperlukan.
5. Semua halaman harus responsive.
6. Gunakan reusable components.
7. Gunakan empty state, loading state, dan error state.
8. Prioritaskan aksesibilitas.
9. Jangan mengorbankan readability demi estetika.
10. Konsistensi lebih penting daripada variasi desain.

## 19.3 Code Quality

- Hindari duplicated code.
- Hindari giant components.
- Hindari business logic di Blade.
- Gunakan Eloquent relationships.
- Gunakan eager loading.
- Gunakan database indexes.
- Tambahkan automated tests.
- Dokumentasikan konfigurasi.
- Gunakan clear naming conventions.

## 19.4 Development Workflow

Coding agent harus bekerja bertahap:

1. Analisis PRD.
2. Buat implementation plan.
3. Buat database schema.
4. Buat design system.
5. Implementasikan fitur berdasarkan roadmap.
6. Jalankan migration dan testing.
7. Periksa keamanan.
8. Periksa responsive layout.
9. Perbaiki bug.
10. Dokumentasikan hasil.

Jangan langsung membangun seluruh aplikasi dalam satu implementasi besar tanpa validasi bertahap.

---

# 20. MVP SUCCESS METRICS

Target evaluasi awal setelah 90 hari peluncuran.

| Metric | Target |
|---|---:|
| Lowongan terpublikasi | 150 |
| Perusahaan terdaftar | 50 |
| Pengajuan lowongan mandiri | 30 |
| Pengunjung bulanan | 3.000 |
| Apply clicks | 500 |
| Paid CV generations | 30 |
| Paid job postings | 15 |
| Lowongan terverifikasi | 100% dari lowongan yang diberi badge verified |

Angka merupakan target awal untuk validasi bisnis, bukan proyeksi yang dijamin.

---

# 21. FINAL PRODUCT PRINCIPLES

KerjaJambi harus dibangun berdasarkan lima prinsip:

**1. Simplicity**

Pencari kerja harus dapat menemukan lowongan tanpa proses yang rumit.

**2. Trust**

Informasi lowongan harus jelas sumbernya dan melalui moderasi.

**3. Accessibility**

Website harus nyaman digunakan melalui smartphone dengan koneksi internet standar.

**4. Practical AI**

AI harus menyelesaikan masalah nyata, bukan sekadar menjadi fitur pemasaran.

**5. Sustainable Business**

Monetisasi harus mendukung operasional tanpa mengganggu pengalaman pengguna.

---

# FINAL INSTRUCTION TO AI CODING AGENT

Bangun KerjaJambi sebagai portal lowongan kerja lokal yang modern, ringan, profesional, dan mudah digunakan.

Prioritaskan pengalaman pencari kerja sebagai pengguna utama.

Gunakan pendekatan Clean Minimalist UI dengan warna netral, tipografi yang konsisten, whitespace yang cukup, dan komponen sederhana.

Jangan membuat desain yang terlihat seperti template AI-generated dashboard.

Hindari gradient, glassmorphism, ilustrasi dekoratif, animasi berlebihan, dan penggunaan warna yang tidak konsisten.

Setiap elemen antarmuka harus memiliki tujuan fungsional.

Bangun sistem secara modular, aman, SEO-friendly, dan kompatibel dengan shared hosting.

**The primary objective is not to build the most feature-rich job portal, but to build the most practical and trusted local job discovery platform in Jambi.**
