@props([
    'action',
    'filters' => [],
    'cities' => [],
    'districts' => collect(),
    'categories' => collect(),
    'educationLevels' => [],
    'jobTypes' => [],
    'hideCategory' => false,
    'hideCity' => false,
    'idPrefix' => 'filter',
])

@php
    $districtItems = $districts->map(fn ($d) => [
        'slug' => $d->slug,
        'name' => $d->name,
        'city' => $d->city,
        'city_slug' => $d->city_slug ?: \Illuminate\Support\Str::slug($d->city),
    ])->values();
    $groupedDistricts = $districts->groupBy('city');
@endphp

<search>
    <form
        action="{{ $action }}"
        method="GET"
        class="space-y-4"
        x-data="{
            selectedCity: @js($filters['city'] ?? ''),
            selectedDistrict: @js($filters['district'] ?? ''),
            allDistricts: @js($districtItems),
            syncDistrictOptions(resetIfMismatch = false) {
                const select = this.$refs.districtSelect;
                if (!select) return;
                const filtered = this.selectedCity
                    ? this.allDistricts.filter(d => d.city_slug === this.selectedCity)
                    : this.allDistricts;
                if (resetIfMismatch && this.selectedDistrict && !filtered.some(d => d.slug === this.selectedDistrict)) {
                    this.selectedDistrict = '';
                }
                const current = this.selectedDistrict;
                select.innerHTML = '';
                const emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = this.selectedCity ? 'Semua Kecamatan di Wilayah Ini' : 'Semua Kecamatan';
                select.appendChild(emptyOpt);

                if (this.selectedCity) {
                    for (const item of filtered) {
                        const opt = document.createElement('option');
                        opt.value = item.slug;
                        opt.textContent = item.name;
                        if (item.slug === current) opt.selected = true;
                        select.appendChild(opt);
                    }
                } else {
                    const groups = new Map();
                    for (const item of filtered) {
                        if (!groups.has(item.city)) groups.set(item.city, []);
                        groups.get(item.city).push(item);
                    }
                    for (const [cityLabel, items] of groups.entries()) {
                        const group = document.createElement('optgroup');
                        group.label = cityLabel;
                        for (const item of items) {
                            const opt = document.createElement('option');
                            opt.value = item.slug;
                            opt.textContent = item.name;
                            if (item.slug === current) opt.selected = true;
                            group.appendChild(opt);
                        }
                        select.appendChild(group);
                    }
                }
            }
        }"
        x-init="syncDistrictOptions(false)"
    >
        @if (! empty($filters['q']))
            <input type="hidden" name="q" value="{{ $filters['q'] }}">
        @endif

        @unless ($hideCity)
            <div>
                <label for="{{ $idPrefix }}-city" class="block text-[13px] font-medium text-[#334155]">
                    Kabupaten / Kota
                </label>
                <select
                    id="{{ $idPrefix }}-city"
                    name="city"
                    x-model="selectedCity"
                    @change="syncDistrictOptions(true)"
                    class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
                >
                    <option value="">Semua Provinsi Jambi</option>
                    @foreach ($cities as $citySlug => $cityName)
                        <option value="{{ $citySlug }}" @selected(($filters['city'] ?? '') === $citySlug)>
                            {{ $cityName }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endunless

        <div>
            <label for="{{ $idPrefix }}-district" class="block text-[13px] font-medium text-[#334155]">
                Kecamatan
            </label>
            <select
                id="{{ $idPrefix }}-district"
                name="district"
                x-ref="districtSelect"
                x-model="selectedDistrict"
                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
            >
                <option value="">Semua Kecamatan</option>
                @foreach ($groupedDistricts as $cityName => $items)
                    <optgroup label="{{ $cityName }}">
                        @foreach ($items as $district)
                            <option value="{{ $district->slug }}" @selected(($filters['district'] ?? '') === $district->slug)>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        @unless ($hideCategory)
            <div>
                <label for="{{ $idPrefix }}-category" class="block text-[13px] font-medium text-[#334155]">
                    Kategori Pekerjaan
                </label>
                <select
                    id="{{ $idPrefix }}-category"
                    name="category"
                    class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endunless

        <div>
            <label for="{{ $idPrefix }}-education" class="block text-[13px] font-medium text-[#334155]">
                Pendidikan Minimal
            </label>
            <select
                id="{{ $idPrefix }}-education"
                name="education"
                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
            >
                <option value="">Semua Jenjang</option>
                @foreach ($educationLevels as $edu)
                    <option value="{{ $edu->value }}" @selected(($filters['education'] ?? '') === $edu->value)>
                        {{ $edu->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $idPrefix }}-job-type" class="block text-[13px] font-medium text-[#334155]">
                Jenis Pekerjaan
            </label>
            <select
                id="{{ $idPrefix }}-job-type"
                name="job_type"
                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
            >
                <option value="">Semua Jenis</option>
                @foreach ($jobTypes as $type)
                    <option value="{{ $type->value }}" @selected(($filters['job_type'] ?? '') === $type->value)>
                        {{ $type->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="{{ $idPrefix }}-sort" class="block text-[13px] font-medium text-[#334155]">
                Urutkan Hasil
            </label>
            <select
                id="{{ $idPrefix }}-sort"
                name="sort"
                class="mt-1.5 h-11 w-full rounded-[8px] border border-[#CBD5E1] bg-white pl-3.5 pr-10 text-sm text-ink transition-colors duration-150 hover:border-[#94A3B8]"
            >
                <option value="default" @selected(($filters['sort'] ?? 'default') === 'default')>Prioritas Utama</option>
                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>Terbaru</option>
                <option value="salary_desc" @selected(($filters['sort'] ?? '') === 'salary_desc')>Gaji Tertinggi</option>
            </select>
        </div>

        <div class="pt-0.5">
            <label
                for="{{ $idPrefix }}-salary-disclosed"
                class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-[8px] border border-border bg-white px-3 py-2.5 text-sm leading-snug text-ink transition-colors duration-150 hover:border-[#CBD5E1]"
            >
                <input
                    id="{{ $idPrefix }}-salary-disclosed"
                    type="checkbox"
                    name="salary_disclosed"
                    value="1"
                    @checked(filter_var($filters['salary_disclosed'] ?? false, FILTER_VALIDATE_BOOLEAN))
                    class="h-4 w-4 shrink-0 rounded border-[#CBD5E1]"
                >
                <span>Hanya tampilkan gaji transparan</span>
            </label>
        </div>

        <div class="flex flex-col gap-2.5 border-t border-border pt-4">
            <button
                type="submit"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] bg-primary px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-primary-hover"
            >
                Terapkan Filter
            </button>
            <a
                href="{{ $action }}"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-[8px] border border-border bg-white px-4 text-sm font-medium text-ink transition-colors duration-150 hover:bg-[#F1F5F9]"
            >
                Hapus Filter
            </a>
        </div>
    </form>
</search>
