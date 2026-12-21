# Design System KerjaJambi

Dokumen ini berisi spesifikasi visual dan komponen antarmuka **KerjaJambi** berdasarkan PRD Section 7 dan Section 8.

## 1. Identitas & Arah Desain

- **Produk:** KerjaJambi (Portal Lowongan Kerja Lokal & AI Career Assistant Kota Jambi)
- **Gaya Utama:** Clean Minimalist Job Portal
- **Karakter:** Tenang, terstruktur, cepat dipindai di layar ponsel, fokus pada keterbacaan informasi lowongan dan kredibilitas sumber.
- **Dial Karakter:** `ENERGY 1 / RHYTHM 2 / MOTION 1`
  - `ENERGY 1`: Penekanan visual tertahan, tanpa efek mencolok atau kontras berlebihan.
  - `RHYTHM 2`: Variasi tata letak mengikuti kebutuhan konten tiap halaman (search hero, daftar kartu, detail berstruktur, form bertahap).
  - `MOTION 1`: Transisi fungsional singkat (hover 150ms, buka/tutup drawer dan modal), tanpa animasi dekoratif.

## 2. Palet Warna & Token Tailwind CSS v4

| Token | Hex | Peran Penggunaan |
|---|---|---|
| `primary` | `#2563EB` | Tombol aksi utama, tautan aktif, focus ring |
| `primary-hover` | `#1D4ED8` | State hover dan active tombol utama |
| `background` | `#FFFFFF` | Latar utama halaman dan card |
| `surface` | `#F8FAFC` | Latar section sekunder, sidebar filter, slot sponsor/partner |
| `border` | `#E2E8F0` | Garis tepi card, pemisah section, border tabel dan input |
| `text-primary` | `#0F172A` | Judul halaman, nama posisi, isi konten utama |
| `text-secondary` | `#64748B` | Nama perusahaan, metadata lokasi, caption, placeholder |
| `success` | `#16A34A` | Status terverifikasi, pembayaran lunas, aksi berhasil |
| `warning` | `#D97706` | Status pending review, badge urgent, peringatan ringan |
| `danger` | `#DC2626` | Pesan error validasi, status ditolak, risiko penipuan tinggi |

### Token CSS `@theme` (untuk `resources/css/app.css`)

```css
@theme {
  --font-sans: "Inter", "Geist", ui-sans-serif, system-ui, sans-serif;

  --color-primary: #2563EB;
  --color-primary-hover: #1D4ED8;
  --color-background: #FFFFFF;
  --color-surface: #F8FAFC;
  --color-border: #E2E8F0;
  --color-ink: #0F172A;
  --color-muted: #64748B;
  --color-success: #16A34A;
  --color-warning: #D97706;
  --color-danger: #DC2626;

  --radius-control: 8px;
  --radius-card: 12px;
}
```

### Aturan Kontras & Keterbacaan (WCAG AA)

- Teks `#0F172A` di atas `#FFFFFF` atau `#F8FAFC` (rasio kontras > 14:1).
- Teks `#FFFFFF` di atas tombol `#2563EB` (rasio kontras ~5.1:1, lolos AA untuk teks normal).
- Teks sekunder `#64748B` di atas `#FFFFFF` (rasio kontras ~4.7:1); pada latar `#F8FAFC` gunakan `#475569` bila ukuran teks di bawah 14px.
- Warna status (`success`, `warning`, `danger`) hanya dipakai pada badge status, banner peringatan, dan pesan validasi. Jangan memberi warna latar berbeda pada setiap kartu lowongan.

## 3. Tipografi

- **Keluarga Font:** `Inter` sebagai pilihan utama (`font-display: swap`), fallback `Geist, ui-sans-serif, system-ui, sans-serif`.
- **Angka Nominal:** Gunakan `tabular-nums` pada angka gaji, harga paket, tarif CV, dan statistik angka.

| Elemen | Ukuran Desktop / Mobile | Line Height | Font Weight |
|---|---|---|---|
| `H1` | `28px - 36px` (`text-[28px] md:text-4xl`) | `1.2` | `700` |
| `H2` | `22px - 28px` (`text-[22px] md:text-[28px]`) | `1.25` | `600` |
| `H3` | `18px - 20px` (`text-lg md:text-xl`) | `1.35` | `600` |
| `Body` | `14px - 16px` (`text-sm md:text-base`) | `1.6` | `400 - 500` |
| `Caption` | `12px - 13px` (`text-xs md:text-[13px]`) | `1.4` | `400 - 500` |

## 4. Sistem Spacing & Grid Layout

- **Basis Skala:** kelipatan `4px` (`4px`, `8px`, `12px`, `16px`, `24px`, `32px`, `48px`, `64px`).
- **Container Desktop:** lebar maksimum `1200px`, terpusat (`mx-auto px-4 sm:px-6`).
- **Grid Desktop:**
  - Daftar lowongan: grid 1-3 kolom (beranda 3 kolom untuk Featured, direktori `/loker` sidebar filter kiri 280px + daftar hasil 1 atau 2 kolom di kanan).
  - Detail lowongan `/loker/{slug}`: 1 kolom konten utama (maks ~760px) dengan sidebar aksi dan ringkasan perusahaan di sebelah kanan.
- **Layout Mobile (`375px`):**
  - Tata letak 1 kolom penuh tanpa horizontal overflow.
  - Input pencarian dan seluruh tombol CTA utama selebar kontainer (`w-full`).
  - Filter di `/loker` dipicu tombol yang membuka drawer/bottom sheet.
  - Sticky application bar hanya tampil di halaman detail lowongan pada breakpoint mobile (`md:hidden`).

## 5. Spesifikasi Komponen Inti

### Buttons
- Tinggi standar `40px - 44px` (`min-h-[44px]` pada mobile untuk memenuhi tap target).
- Border radius `8px`, padding horizontal `16px - 20px`, font weight `500` atau `600`.
- Varian:
  - **Primary:** latar `#2563EB`, teks `#FFFFFF`, hover `#1D4ED8`.
  - **Secondary (Outline):** latar `#FFFFFF`, border `1px solid #E2E8F0`, teks `#0F172A`, hover latar `#F8FAFC`.
  - **Danger:** latar `#DC2626`, teks `#FFFFFF` (khusus aksi destruktif/tolak).
- Fokus: `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2`.

### Cards
- Latar `#FFFFFF`, border `1px solid #E2E8F0`, border radius `10px - 12px`, shadow sangat tipis (`shadow-xs`) atau tanpa shadow.
- Padding seragam `16px` di mobile dan `20px - 24px` di desktop.
- Hindari kartu bersarang lebih dari satu tingkat.

### Inputs & Form Controls
- Tinggi input teks dan select `44px`, border `1px solid #E2E8F0` (atau `#CBD5E1` untuk batas lebih tegas), radius `8px`, latar `#FFFFFF`.
- Label wajib berada di atas input dengan ukuran `14px` font weight `500`.
- Pesan error validasi berwarna `#DC2626` (`13px`) langsung di bawah field terkait.

### Badges (Maksimal 5 Jenis)
Badge hanya boleh dipakai untuk lima status berikut:
1. `Verified` (Terverifikasi): latar `#DCFCE7`, teks `#166534`, ikon `badge-check`.
2. `Featured` (Unggulan): latar `#DBEAFE`, teks `#1E40AF`, ikon `star`.
3. `Urgent` (Segera): latar `#FEF3C7`, teks `#92400E`, ikon `clock`.
4. `Expired` (Kedaluwarsa): latar `#F1F5F9`, teks `#475569`.
5. `Pending` (Menunggu Review): latar `#FEF3C7`, teks `#92400E`.

Dilarang mengubah semua metadata (pendidikan, sistem kerja, jam kerja, kategori) menjadi deretan badge warna-warni.

### Job Listing Card (`<x-job-card>`)
Field yang boleh tampil di kartu daftar:
1. Logo perusahaan (`40x40px` atau `44x44px`, radius `8px`, atau inisial netral jika tidak ada logo).
2. Nama posisi (tautan utama kartu, maks 2 baris).
3. Nama perusahaan.
4. Lokasi kecamatan.
5. Jenis pekerjaan (misal Full-Time, Part-Time).
6. Rentang gaji (hanya jika `salary_disclosed = true` dan nominal tersedia).
7. Badge `Featured` dan/atau `Verified` bila aktif.
8. Tanggal publikasi.

### Modal & Drawer (`<x-modal>`)
- Wajib mendukung penutupan lewat tombol tutup (`X`), klik area backdrop, dan tombol keyboard `Escape`.
- Wajib memiliki atribut aksesibilitas `role="dialog"`, `aria-modal="true"`, dan `aria-labelledby`.

### States Wajib
- **Empty State (`<x-empty-state>`):** Ikon Lucide netral, judul singkat jelas, kalimat penjelas satu baris, dan satu tombol aksi pemulihan (misal `Hapus Filter`).
- **Loading State (`<x-loading-state>`):** Skeleton abu-abu solid atau spinner halus saat Livewire memproses request AI/upload.
- **Error State (`<x-error-state>`):** Banner border `#FECACA` dengan latar `#FEF2F2` dan pesan tindakan yang jelas tanpa teks stack trace.

### Slot Sponsor & Partner Ekosistem
- Latar `#F8FAFC`, border `1px solid #E2E8F0`, radius `10px`.
- Wajib menampilkan label teks kecil `Sponsor` atau `Partner` di sudut atas kartu.
- Maksimal 1 slot promo aktif per area konten, tanpa popup otomatis, dan tidak boleh mengalahkan ukuran tombol CTA utama.
- Rail sponsor kiri dan kanan di Beranda hanya tampil pada layar minimal 1600 px, memakai sticky di bawah header, dan tidak menutupi konten utama.
- Banner iklan bagian bawah Beranda dapat memakai ruang hingga lebar 1600 px dan tinggi 200 px.

## 6. Struktur Halaman Utama (PRD Section 8)

1. **Header & Navigasi:** Logo KerjaJambi, 4 tautan utama (`Beranda`, `Cari Loker`, `Pasang Loker`, `Cek CV`), dan tombol `Pasang Loker` di kanan. Mobile memakai tombol menu menuju drawer.
2. **Homepage (`/`):**
   - Hero fokus search bar (Headline `Temukan Pekerjaan di Jambi`, deskripsi singkat, input kata kunci, dropdown kecamatan, tombol `Cari Lowongan`, tanpa ilustrasi besar atau latar dekoratif)
   - Quick Categories (8 kategori inti)
   - Featured Jobs
   - Latest Jobs
   - Local Career Information (tautan panduan, tips, cek CV)
   - Sponsor Slot (`homepage`, opsional jika aktif)
   - Footer
3. **Job Listing (`/loker` & `/loker/kategori/{slug}`):**
   - Judul halaman (dan pengantar SEO lokal untuk halaman kategori)
   - Search bar + jumlah hasil (`Menampilkan X lowongan`)
   - Filter sidebar (desktop) / filter drawer (mobile) berbasis `<form method="GET">`
   - Daftar `job-card` (15 item per halaman) + pagination server-side
4. **Job Detail (`/loker/{slug}`):**
   - Breadcrumb
   - Blok A (Header + trust badges)
   - Blok B (Info Loker terstruktur)
   - Blok C (Deskripsi, Tanggung Jawab, Kualifikasi, Instruksi)
   - Blok D (Info Perusahaan)
   - Blok E (Sumber & Verifikasi)
   - Blok F (Anti-Scam Notice wajib)
   - Prioritas CTA: 1. `Lamar Sekarang`, 2. `Buat Pesan Lamaran`, 3. `Sesuaikan CV`, sekunder `Laporkan Loker`
   - Lowongan terkait / alternatif aktif saat mode Kedaluwarsa
   - Sticky application bar hanya di viewport mobile
5. **Employer Form (`/pasang-loker`):**
   - Progress indicator 5 langkah (`1. Perusahaan`, `2. Lowongan`, `3. Lamaran`, `4. Paket & Kontak`, `5. Review & Submit`) dengan data tetap terjaga saat berpindah langkah.
6. **Tracking (`/tracking/{code}`):**
   - Ringkasan status pembayaran, status moderasi, catatan admin, dan tombol unduh invoice PDF tanpa menampilkan data kontak pengirim.
7. **CV Tailor (`/cek-cv` & `/cek-cv/status/{code}`):**
   - Form satu alur (pilih lowongan opsional, tab Upload CV atau Isi Data Manual, kontak wajib, checkbox persetujuan UU PDP, informasi tarif, tombol bayar) dan halaman status sederhana dengan timer masa berlaku link unduhan 24 jam.

## 7. Larangan Keras UI (PRD Section 7.7)

1. Dilarang memakai gradient background.
2. Dilarang memakai efek glassmorphism (`backdrop-blur`).
3. Dilarang membuat kartu bertingkat secara berlebihan.
4. Dilarang memasang animasi dekoratif berlebihan.
5. Dilarang menyisipkan ilustrasi AI generik tanpa kebutuhan fungsional.
6. Dilarang memakai emoji sebagai ikon UI; gunakan ikon Lucide secara konsisten.
7. Dilarang memakai terlalu banyak variasi warna di luar token Section 2.
8. Dilarang membuat banner sponsor/partner lebih mencolok daripada daftar lowongan.
9. Dilarang mencampur ukuran dan ketebalan font di luar skala Section 3.
10. Dilarang menambah elemen dekoratif tanpa fungsi nyata.

## 8. Checklist Kualitas Aksesibilitas & Mobile

- Seluruh elemen interaktif dapat diakses memakai keyboard (`Tab`, `Enter`, `Escape`).
- Seluruh tombol dan kontrol form di mobile memiliki tinggi minimal `44px`.
- Tidak ada horizontal scroll pada lebar layar `375px`.
- Fitur pencarian dan filter `/loker` tetap berjalan penuh saat JavaScript nonaktif.
- Semua gambar dekoratif atau avatar placeholder memiliki atribut `alt` yang tepat.
