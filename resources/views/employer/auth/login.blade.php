<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 md:py-14">
        <div class="mx-auto max-w-md rounded-[12px] border border-border bg-white p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-ink">Masuk Akun Perusahaan</h1>
            <p class="mt-1.5 text-sm text-[#475569]">
                Masuk untuk mengisi data perusahaan otomatis saat pasang loker dan mengelola lowongan aktifmu.
            </p>

            @if (session('status'))
                <div class="mt-4 rounded-[8px] border border-[#BBF7D0] bg-[#F0FDF4] px-3.5 py-2.5 text-xs font-medium text-[#166534]">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('employer.login.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="login-email" class="block text-sm font-medium text-ink">Email Perusahaan</label>
                    <input
                        id="login-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-medium text-ink">Kata Sandi</label>
                    <input
                        id="login-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-[#475569]">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-border">
                    <span>Ingat sesi masuk saya</span>
                </label>

                <button
                    type="submit"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 border-t border-border pt-4 text-center text-sm text-[#475569]">
                Belum punya akun perusahaan?
                <a href="{{ route('employer.register') }}" class="font-semibold text-primary hover:underline">Daftar gratis</a>
                <p class="mt-2 text-xs">
                    Atau <a href="{{ route('employer.create') }}" class="text-primary hover:underline">pasang loker langsung tanpa daftar</a>.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
