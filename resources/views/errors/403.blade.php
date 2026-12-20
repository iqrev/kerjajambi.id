<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Akses Ditolak (403) | KerjaJambi</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-background text-ink antialiased flex items-center justify-center px-4 py-12">
    <main class="w-full max-w-lg rounded-[12px] border border-border bg-white p-8 text-center">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#FEF2F2] text-sm font-bold text-danger">
            403
        </span>
        <h1 class="mt-4 text-2xl font-bold text-ink">Akses Tidak Diizinkan</h1>
        <p class="mt-2 text-sm leading-relaxed text-[#475569]">
            Halaman ini hanya dapat diakses oleh pengguna yang memiliki hak akses yang sesuai.
        </p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a
                href="{{ url('/') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
            >
                Kembali ke Beranda
            </a>
            <a
                href="{{ url('/loker') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-5 text-sm font-medium text-ink hover:bg-surface"
            >
                Cari Loker
            </a>
        </div>
    </main>
</body>
</html>
