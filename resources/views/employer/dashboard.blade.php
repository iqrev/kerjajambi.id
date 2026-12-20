<x-layouts.app :seo="$seo">
    <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 md:py-10">
        <div class="flex flex-col gap-4 border-b border-border pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-ink md:text-3xl">Dashboard Perusahaan</h1>
                <p class="mt-1 text-sm text-[#475569]">
                    Halo, <strong class="text-ink">{{ $user->name }}</strong>. Profil perusahaan kamu otomatis terisi setiap kali memasang loker baru.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('employer.create') }}"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-[8px] bg-primary px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
                >
                    <x-lucide-plus class="h-4 w-4" aria-hidden="true" />
                    <span>Pasang Loker Baru</span>
                </a>
                <form action="{{ route('employer.logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink hover:bg-surface"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-[8px] border border-[#BBF7D0] bg-[#F0FDF4] px-4 py-3 text-sm font-medium text-[#166534]">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-8 grid gap-8 lg:grid-cols-[360px_minmax(0,1fr)] lg:items-start">
            {{-- Company Profile Card & Form --}}
            <section class="rounded-[12px] border border-border bg-white p-5">
                <h2 class="text-base font-semibold text-ink">Profil Perusahaan Tersimpan</h2>
                <p class="mt-1 text-xs text-[#475569]">Data ini otomatis digunakan saat Anda membuka formulir Pasang Loker.</p>

                @if ($company)
                    <form action="{{ route('employer.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                        @csrf
                        @method('PUT')

                        <div class="flex items-center gap-3">
                            @if ($company->logo)
                                <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo {{ $company->name }}" class="h-14 w-14 rounded-[8px] border border-border object-cover">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-[8px] border border-border bg-surface text-sm font-bold text-ink">
                                    {{ $company->initials() }}
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <label for="prof-logo" class="block text-xs font-medium text-ink">Ganti Logo (Opsional)</label>
                                <input id="prof-logo" type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="mt-1 block w-full text-xs text-[#475569]">
                                @error('logo')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="prof-name" class="block text-xs font-medium text-ink">Nama Perusahaan</label>
                            <input id="prof-name" type="text" name="name" value="{{ old('name', $company->name) }}" required class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="prof-phone" class="block text-xs font-medium text-ink">Telepon / WA</label>
                                <input id="prof-phone" type="text" name="phone" value="{{ old('phone', $company->phone) }}" required class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            </div>
                            <div>
                                <label for="prof-email" class="block text-xs font-medium text-ink">Email</label>
                                <input id="prof-email" type="email" name="email" value="{{ old('email', $company->email) }}" required class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            </div>
                        </div>

                        <div>
                            <label for="prof-district" class="block text-xs font-medium text-ink">Kecamatan</label>
                            <select id="prof-district" name="district_id" required class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}" @selected((int) old('district_id', $company->district_id) === $district->id)>
                                        {{ $district->city }} - {{ $district->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="prof-address" class="block text-xs font-medium text-ink">Alamat Lengkap</label>
                            <textarea id="prof-address" name="address" rows="2" required class="mt-1 w-full rounded-[8px] border border-[#CBD5E1] bg-white p-2.5 text-sm text-ink">{{ old('address', $company->address) }}</textarea>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="prof-web" class="block text-xs font-medium text-ink">Website</label>
                                <input id="prof-web" type="url" name="website" value="{{ old('website', $company->website) }}" class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            </div>
                            <div>
                                <label for="prof-ig" class="block text-xs font-medium text-ink">Instagram</label>
                                <input id="prof-ig" type="text" name="instagram" value="{{ old('instagram', $company->instagram) }}" placeholder="@usaha" class="mt-1 h-10 w-full rounded-[8px] border border-[#CBD5E1] bg-white px-3 text-sm text-ink">
                            </div>
                        </div>

                        <button type="submit" class="inline-flex min-h-[42px] w-full items-center justify-center rounded-[8px] border border-border bg-surface px-4 text-sm font-semibold text-ink hover:border-primary/40">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                @endif
            </section>

            {{-- Company Jobs List --}}
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-ink">Lowongan Perusahaan ({{ $jobs->count() }})</h2>
                </div>

                @if ($jobs->isEmpty())
                    <div class="rounded-[12px] border border-border bg-surface p-8 text-center">
                        <p class="text-base font-semibold text-ink">Belum ada lowongan yang dikirim</p>
                        <p class="mt-1 text-sm text-[#475569]">Klik tombol Pasang Loker Baru untuk mulai menayangkan lowongan pertama.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($jobs as $job)
                            <div class="rounded-[12px] border border-border bg-white p-4 sm:p-5">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full border border-border bg-surface px-2.5 py-0.5 text-[11px] font-medium text-ink">
                                                {{ $job->status?->label() ?? 'Pending' }}
                                            </span>
                                            <span class="text-xs text-[#475569]">
                                                {{ $job->category?->name }}
                                            </span>
                                        </div>
                                        <h3 class="mt-1.5 text-base font-semibold text-ink">{{ $job->title }}</h3>
                                        <p class="mt-1 text-xs text-[#475569]">
                                            {{ $job->shortLocation() }} &middot; Dilihat {{ $job->views_count }}x &middot; Klik lamar {{ $job->apply_clicks }}x
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($job->status === \App\Enums\JobStatus::Published)
                                            <a
                                                href="{{ route('jobs.show', $job->slug) }}"
                                                class="inline-flex min-h-[36px] items-center rounded-[8px] border border-border bg-white px-3 text-xs font-medium text-ink hover:bg-surface"
                                            >
                                                Lihat Publik
                                            </a>
                                            <form action="{{ route('employer.jobs.close', $job) }}" method="POST">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="inline-flex min-h-[36px] items-center rounded-[8px] border border-[#FECACA] bg-[#FEF2F2] px-3 text-xs font-medium text-[#991B1B] hover:bg-[#FEE2E2]"
                                                >
                                                    Tutup Loker
                                                </button>
                                            </form>
                                        @endif
                                        <a
                                            href="{{ route('employer.create', ['duplicate' => $job->id]) }}"
                                            class="inline-flex min-h-[36px] items-center rounded-[8px] border border-border bg-surface px-3 text-xs font-medium text-primary hover:border-primary/40"
                                        >
                                            Duplikat
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
