<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Halaman Tidak Ditemukan (404) | KerjaJambi</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-background text-ink antialiased flex items-center justify-center px-4 py-12">
    <main class="w-full max-w-lg rounded-[12px] border border-border bg-white p-8 text-center">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#EFF6FF] text-sm font-bold text-primary">
            404
        </span>
        <h1 class="mt-4 text-2xl font-bold text-ink">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">
            Tautan yang Anda buka mungkin sudah berubah, salah ketik, atau lowongan tersebut sudah tidak tersedia lagi.
        </p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a
                href="{{ url('/loker') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
            >
                Cari Loker Aktif
            </a>
            <a
                href="{{ url('/') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink hover:bg-surface"
            >
                Kembali ke Beranda
            </a>
        </div>
    </main>
</body>
</html>
