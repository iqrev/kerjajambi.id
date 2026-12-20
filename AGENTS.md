# Aturan Proyek & Kontrak Kerja KerjaJambi

Dokumen ini menjadi pegangan wajib untuk developer dan AI coding agent yang bekerja di repositori `/Users/iqbalrevianda/Development/swarnatech/kerjajambi`.

## 1. Peta Dokumen Acuan

- `PRD.md`: Sumber utama kebutuhan produk, alur pengguna, skema tabel, keamanan, SEO, dan acceptance criteria MVP v2.0.
- `TASKS.md`: Papan tugas per gelombang (Wave 1 sampai Wave 6) beserta dependensi dan gate verifikasi.
- `IMPLEMENTATION_PLAN.md`: Rencana pelaksanaan teknis terperinci per fase dan per task (`T1.1` sampai `T6.3`).
- `DESIGN.md`: Data design system (palet warna, tipografi, spacing, komponen, wireframe halaman, dan batasan visual).
- `docs/ARCHITECTURE.md`: Struktur folder lengkap, peta route, rancangan 23 tabel database, kontrak service layer, dan jadwal cron shared hosting.

## 2. Stack Terkunci

Jangan mengganti stack di bawah tanpa persetujuan pemilik proyek:

- Backend: Laravel 12, PHP 8.2+ (lokal ServBay PHP 8.3, produksi Hostinger PHP 8.4)
- Frontend: Livewire 3, Alpine.js, Tailwind CSS v4
- Admin Panel: Filament v4 (`^4.0`)
- Database: MySQL 8 / MariaDB (testing otomatis boleh memakai SQLite in-memory)
- Queue, Cache, Session: Laravel Database Driver (`QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`)
- PDF & Dokumen: `barryvdh/laravel-dompdf`, `smalot/pdfparser`, PHP `ZipArchive` untuk DOCX
- Ikon UI: Lucide Icons (`blade-lucide-icons` kompatibel Laravel 12)
- Integrasi Eksternal: AI (`gemini`, `groq`, `claude`, `mock`), Payment (`midtrans`, `xendit`, `tripay`, `mock`)

## 3. Aturan Arsitektur & Kualitas Kode

1. Gunakan arsitektur monolit Laravel yang modular, server-rendered, dan mobile-first dengan JavaScript seminimal mungkin.
2. Pertahankan controller dan komponen Livewire tetap tipis. Pindahkan seluruh logika bisnis dan integrasi pihak ketiga ke `app/Services/*`.
3. Validasi input wajib melalui Form Request atau aturan validasi Livewire sebelum data menyentuh database.
4. Hindari N+1 query dengan eager loading (`with(...)`) dan jaga penggunaan index database pada query pencarian.
5. Bungkus proses kritis (pembuatan order, pemrosesan webhook pembayaran, moderasi status lowongan, penghapusan data kedaluwarsa) di dalam `DB::transaction()`.
6. Di seluruh migration, gunakan kolom `string` yang dipetakan ke PHP Backed Enum (`app/Enums/*`) sebagai pengganti `ENUM` native MySQL agar migrasi tetap berjalan mulus di MySQL 8 maupun SQLite test.
7. Jangan membangun fitur di luar ruang lingkup MVP yang tercantum di PRD Section 2.2 (aplikasi mobile native, chat realtime, login wajib pencari kerja, ATS perusahaan, scraping otomatis, atau komunitas).

## 4. Aturan Shared Hosting & Hostinger PHP 8.4

1. Dilarang memakai atau bergantung pada Redis, Supervisor, Horizon, Docker produksi, Node.js runtime produksi, atau proses background permanen.
2. Tabel queue Laravel wajib dinamai `queue_jobs` dan `queue_job_batches` di `config/queue.php` agar tidak bentrok dengan tabel lowongan kerja `jobs`.
3. Semua aset CSS/JS harus di-build di lokal (`npm run build`) sebelum diunggah atau dideploy ke server produksi.
4. Eksekusi cron di cPanel/hPanel memakai 1 baris perintah `schedule:run` setiap menit menggunakan binary PHP 8.4 Hostinger: `/opt/alt/php84/usr/bin/php`.
5. Pemrosesan queue memakai perintah batch aman tanpa worker permanen: `queue:work --stop-when-empty --max-time=50 --tries=3` dengan `withoutOverlapping()`.
6. Untuk Composer di server Hostinger, gunakan binary `/opt/alt/php84/usr/bin/php /usr/local/bin/composer`.

## 5. Aturan Keamanan, Privasi & Anti-Scam

1. **Zero Auto-Publish:** Kiriman dari form `/pasang-loker` maupun hasil ekstraksi AI Smart Ingest wajib masuk status `pending_review` dan hanya dapat tayang setelah moderasi manusia.
2. **Privasi CV & UU PDP:**
   - File CV asli dan hasil PDF wajib disimpan pada disk privat `private_cv` (`storage/app/private/cv`), dilarang keras disimpan di disk `public` atau diakses lewat URL statis.
   - Jangan mencetak isi teks CV, email pelamar, nomor HP, atau `manual_input_payload` ke file log aplikasi maupun `ai_usage_logs`.
   - Unduhan hasil CV wajib lewat `URL::temporarySignedRoute` dengan masa berlaku 24 jam.
   - Command `cv:purge-expired` wajib menghapus file fisik CV dan mengosongkan `manual_input_payload` setelah masa retensi 24 jam habis, tanpa menghapus catatan transaksi pembayaran.
3. **Pembayaran Sebelum Pemrosesan AI CV:** Proses AI CV Tailor (`ProcessCvTailorJob`) dilarang dijalankan sebelum callback webhook payment sah berstatus `paid`.
4. **Keamanan Webhook Payment:**
   - Endpoint `/webhooks/payment/{provider}` dikecualikan dari CSRF, tetapi wajib memverifikasi signature kriptografi masing-masing provider (tolak `403` jika tidak sah).
   - Wajib gunakan `DB::transaction()` dan `lockForUpdate()`, verifikasi nominal cocok terhadap kolom `payments.amount` (tolak `422` jika selisih), serta jaga idempotency untuk callback ganda.
   - Dilarang mempercayai nominal atau status pembayaran dari parameter redirect browser frontend.
5. **Validasi Upload Berbasis Isi File:** Seluruh unggahan (CV PDF/DOCX maks 2 MB, poster ingest JPG/JPEG/PNG/WebP maks 3 MB, logo/banner maks 2 MB) wajib divalidasi tipe MIME-nya dari isi file (`finfo`), bukan dari ekstensi nama file saja.
6. **Anti-SSRF & Sanitasi:** Mode input URL pada AI Smart Ingest wajib menolak IP private, loopback (`127.0.0.1`, `localhost`), dan skema non-HTTP(S). Parser DOCX wajib menonaktifkan pemuatan entitas eksternal XML (`LIBXML_NONET`).
7. **Proteksi PII di Tracking Publik:** Halaman `/tracking/{code}` dilarang menampilkan `contact_name`, `contact_email`, atau `contact_phone` pengirim.
8. **Anti-Spam:** Pasang rate limiting berbasis cache database dan field honeypot pada form publik (`/pasang-loker`, modal lapor loker, dan modal generator pesan lamaran yang dibatasi maksimal 5 generasi per IP per 10 menit).
9. **Otorisasi Admin vs Moderator:** Role `moderator` hanya boleh mengelola lowongan, meninjau laporan, dan membaca data perusahaan. Akses ke Payment, Package, Sponsor, User Management, Audit Log, dan System/SEO Settings wajib ditolak (`403`).

## 6. Aturan AI, UI & Copywriting

1. **Integritas Data AI:** AI dilarang mengarang gaji, alamat, kontak, pengalaman kerja, pendidikan, atau sertifikasi. Informasi yang tidak tertulis di sumber wajib bernilai `null`.
2. **Standar UI:** Sebelum membuat atau mengubah komponen antarmuka, baca `DESIGN.md` dan patuhi 10 larangan visual PRD Section 7.7 (tanpa gradient background, tanpa glassmorphism, tanpa emoji sebagai ikon UI, tanpa animasi dekoratif berlebihan).
3. **Standar Copy Bahasa Indonesia:** Gunakan bahasa Indonesia semi-formal yang ringkas dan natural. Dilarang memakai karakter em dash maupun en dash di seluruh teks UI, dokumentasi, maupun template pesan.
4. **Definisi Selesai Task:** Setiap task dinyatakan selesai hanya setelah kode sesuai spesifikasi, automated test lulus (`php artisan test`), dan aset terkompilasi bersih (`npm run build`) bila menyentuh frontend.
5. **Versioning & Changelog Wajib:** Setiap ada perubahan fitur, perbaikan bug, atau perubahan perilaku sistem, wajib menaikkan nomor versi di `config/kerjajambi.php` (`app.version` mengikuti Semantic Versioning `MAJOR.MINOR.PATCH`) dan mencatat ringkasan perubahannya di `CHANGELOG.md` di bawah heading versi baru beserta tanggal rilis.
