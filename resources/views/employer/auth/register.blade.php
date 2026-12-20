<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 md:py-14">
        <div class="mx-auto max-w-xl rounded-[12px] border border-border bg-white p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-ink">Daftar Akun Perusahaan</h1>
            <p class="mt-1.5 text-sm text-[#475569]">
                Simpan profil perusahaan satu kali agar tidak perlu mengisi ulang data usaha setiap kali membuka lowongan.
            </p>

            <form action="{{ route('employer.register.submit') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reg-name" class="block text-sm font-medium text-ink">Nama PIC / HRD <span class="text-danger">*</span></label>
                        <input
                            id="reg-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-email" class="block text-sm font-medium text-ink">Email Perusahaan <span class="text-danger">*</span></label>
                        <input
                            id="reg-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reg-company-name" class="block text-sm font-medium text-ink">Nama Perusahaan / Usaha <span class="text-danger">*</span></label>
                        <input
                            id="reg-company-name"
                            type="text"
                            name="company_name"
                            value="{{ old('company_name') }}"
                            required
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('company_name')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-company-phone" class="block text-sm font-medium text-ink">Nomor Telepon / WhatsApp <span class="text-danger">*</span></label>
                        <input
                            id="reg-company-phone"
                            type="tel"
                            name="company_phone"
                            value="{{ old('company_phone') }}"
                            required
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('company_phone')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="reg-district" class="block text-sm font-medium text-ink">Kecamatan / Wilayah Usaha <span class="text-danger">*</span></label>
                    <select
                        id="reg-district"
                        name="district_id"
                        required
                        class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                    >
                        <option value="">Pilih kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district->id }}" @selected((int) old('district_id') === $district->id)>
                                {{ $district->city }} - {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('district_id')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reg-address" class="block text-sm font-medium text-ink">Alamat Lengkap Usaha <span class="text-danger">*</span></label>
                    <textarea
                        id="reg-address"
                        name="company_address"
                        rows="2"
                        required
                        class="mt-1.5 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-3 text-sm text-ink"
                    >{{ old('company_address') }}</textarea>
                    @error('company_address')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="reg-password" class="block text-sm font-medium text-ink">Kata Sandi <span class="text-danger">*</span></label>
                        <input
                            id="reg-password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-password-confirm" class="block text-sm font-medium text-ink">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                        <input
                            id="reg-password-confirm"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    Buat Akun Perusahaan
                </button>
            </form>

            <div class="mt-6 border-t border-border pt-4 text-center text-sm text-[#475569]">
                Sudah punya akun?
                <a href="{{ route('employer.login') }}" class="font-semibold text-primary hover:underline">Masuk di sini</a>
            </div>
        </div>
    </div>
</x-layouts.app>
