@props([
    'job',
])

@php
    $salaryText = $job->formattedSalary();
    $isExpired = $job->isCurrentlyExpired();
@endphp

<article class="group relative flex flex-col justify-between rounded-[12px] border border-border bg-white p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_8px_24px_-6px_rgba(15,23,42,0.1)] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 motion-reduce:transition-none motion-reduce:hover:translate-y-0 md:p-5">
    <div>
        <div class="flex items-start gap-3">
            @if ($job->company?->logo)
                <img
                    src="{{ asset('storage/'.$job->company->logo) }}"
                    alt="Logo {{ $job->company->name }}"
                    width="44"
                    height="44"
                    class="h-11 w-11 shrink-0 rounded-[8px] border border-border object-cover transition-colors duration-150 group-hover:border-primary/30"
                    loading="lazy"
                >
            @else
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[8px] border border-border bg-surface text-sm font-semibold text-ink transition-colors duration-150 group-hover:border-primary/30 group-hover:bg-primary/5 group-hover:text-primary"
                    aria-hidden="true"
                >
                    {{ $job->companyInitials() }}
                </div>
            @endif

            <div class="min-w-0 flex-1">
                @if ($isExpired || $job->isFeaturedActive() || $job->is_verified)
                    <div class="mb-1.5 flex flex-wrap items-center gap-1.5">
                        @if ($isExpired)
                            <x-badge variant="expired" />
                        @elseif ($job->isFeaturedActive())
                            <x-badge variant="featured" />
                        @endif

                        @if ($job->is_verified)
                            <x-badge variant="verified" />
                        @endif
                    </div>
                @endif

                <h3 class="text-base font-semibold leading-snug text-ink line-clamp-2">
                    <a
                        href="{{ route('jobs.show', $job->slug) }}"
                        class="transition-colors duration-150 group-hover:text-primary focus-visible:underline focus-visible:outline-none after:absolute after:inset-0 after:content-['']"
                    >
                        {{ $job->title }}
                    </a>
                </h3>

                <p class="mt-0.5 truncate text-sm text-[#475569]">
                    {{ $job->company?->name ?? 'Perusahaan Lokal Jambi' }}
                </p>
            </div>

            <button
                type="button"
                x-data="{
                    jobData: @js([
                        'slug' => $job->slug,
                        'title' => $job->title,
                        'company' => $job->company?->name ?? 'Perusahaan Lokal Jambi',
                        'location' => $job->shortLocation(),
                        'url' => route('jobs.show', $job->slug),
                    ])
                }"
                @click.stop.prevent="$store.savedJobs && $store.savedJobs.toggle(jobData)"
                :aria-pressed="($store.savedJobs && $store.savedJobs.has(jobData.slug)) ? 'true' : 'false'"
                :aria-label="($store.savedJobs && $store.savedJobs.has(jobData.slug)) ? 'Hapus dari tersimpan' : 'Simpan loker'"
                class="relative z-10 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-[6px] border border-border bg-white text-muted transition-colors duration-150 hover:border-primary/40 hover:text-primary"
                :class="($store.savedJobs && $store.savedJobs.has(jobData.slug)) ? 'border-primary/40 bg-[#EFF6FF] text-primary' : ''"
            >
                <x-lucide-bookmark class="h-4 w-4" aria-hidden="true" />
            </button>
        </div>

        <dl class="mt-4 space-y-1.5 text-sm text-[#475569]">
            <div class="flex items-center gap-2">
                <x-lucide-map-pin class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                <dt class="sr-only">Lokasi</dt>
                <dd class="truncate">{{ $job->shortLocation() }}</dd>
            </div>

            <div class="flex items-center gap-2">
                <x-lucide-briefcase class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                <dt class="sr-only">Jenis Pekerjaan</dt>
                <dd>{{ $job->job_type?->label() ?? 'Full Time' }}</dd>
            </div>

            @if ($salaryText)
                <div class="flex items-center gap-2">
                    <x-lucide-banknote class="h-4 w-4 shrink-0 text-muted" aria-hidden="true" />
                    <dt class="sr-only">Gaji</dt>
                    <dd class="font-medium text-ink tabular-nums">{{ $salaryText }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="mt-4 flex items-center justify-between border-t border-border pt-3 text-xs text-[#475569]">
        <span>
            {{ $job->published_at ? 'Tayang '.$job->published_at->translatedFormat('d M Y') : 'Baru masuk' }}
        </span>
        <span class="inline-flex min-h-[36px] items-center gap-1 font-medium text-primary transition-colors duration-150 group-hover:text-primary-hover">
            <span>Lihat Detail</span>
            <x-lucide-arrow-right class="h-3.5 w-3.5 transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true" />
        </span>
    </div>
</article>
