<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-surface text-ink antialiased">
    <main class="grid min-h-screen place-items-center px-4 py-10">
        <section class="w-full max-w-[680px] rounded-[12px] border border-border bg-white px-6 py-10 text-center sm:px-12 sm:py-12">
            <img
                src="{{ asset('images/logo-kerjajambi.png') }}"
                alt="KerjaJambi.id"
                width="180"
                height="36"
                class="mx-auto h-9 w-auto"
            >
            <div class="mx-auto mt-8 flex h-14 w-14 items-center justify-center rounded-[12px] border border-border bg-surface text-primary">
                <x-lucide-wrench class="h-6 w-6" aria-hidden="true" />
            </div>
            <p class="mt-6 text-xs font-semibold uppercase tracking-wide text-primary">Pemeliharaan sistem</p>
            <h1 class="mt-2 text-2xl font-bold leading-tight text-ink sm:text-[28px]">
                KerjaJambi sedang dalam pemeliharaan
            </h1>
            <p class="mx-auto mt-4 max-w-lg text-sm leading-relaxed text-[#475569] sm:text-base">
                Kami sedang memperbarui layanan agar pengalaman Anda lebih baik. Silakan kembali beberapa saat lagi.
            </p>
        </section>
    </main>
</body>
</html>
