<?php

namespace App\Services\Job;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class JobSeoService
{
    /**
     * @param  Collection<int, Job>|null  $showcaseJobs
     * @param  list<array{question: string, answer: string}>  $faqItems
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical: string,
     *     og_type: string,
     *     og_image: string,
     *     schemas: list<array<string, mixed>>
     * }
     */
    public function forHome(?Collection $showcaseJobs = null, array $faqItems = []): array
    {
        $homeUrl = route('home');
        $logoUrl = asset('images/logo-kerjajambi.png');

        $schemas = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => 'KerjaJambi',
                'url' => $homeUrl,
                'inLanguage' => 'id-ID',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => route('jobs.index').'?q={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => 'KerjaJambi',
                'url' => $homeUrl,
                'logo' => $logoUrl,
                'areaServed' => [
                    '@type' => 'AdministrativeArea',
                    'name' => 'Provinsi Jambi, Indonesia',
                ],
            ],
        ];

        if ($showcaseJobs !== null && $showcaseJobs->isNotEmpty()) {
            $itemList = [];
            foreach ($showcaseJobs->values() as $index => $job) {
                $itemList[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => route('jobs.show', $job->slug),
                    'name' => $job->title,
                ];
            }

            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                'name' => 'Lowongan Kerja Terbaru di Provinsi Jambi',
                'numberOfItems' => $showcaseJobs->count(),
                'itemListElement' => $itemList,
            ];
        }

        if ($faqItems !== []) {
            $questions = [];
            foreach ($faqItems as $item) {
                $questions[] = [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $item['answer'],
                    ],
                ];
            }

            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $questions,
            ];
        }

        return [
            'title' => (string) Setting::getValue('seo_site_title', 'KerjaJambi | Lowongan Kerja Provinsi Jambi Terbaru & Terpercaya'),
            'description' => (string) Setting::getValue('seo_meta_description', 'Portal lowongan kerja lokal Kota Jambi dan 11 Kabupaten/Kota di Provinsi Jambi. Temukan loker terbaru yang terkurasi, transparan, dan bebas pungutan biaya.'),
            'canonical' => $homeUrl,
            'og_type' => 'website',
            'og_image' => $logoUrl,
            'schemas' => $schemas,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{title: string, description: string, canonical: string, og_type: string}
     */
    public function forListing(array $filters = []): array
    {
        $keyword = trim((string) ($filters['q'] ?? ''));

        $title = $keyword !== ''
            ? "Cari Loker \"{$keyword}\" di Jambi | KerjaJambi"
            : 'Lowongan Kerja di Jambi Terbaru | KerjaJambi';

        return [
            'title' => $title,
            'description' => 'Telusuri lowongan kerja terbaru di Kota Jambi dan 11 Kabupaten/Kota di Provinsi Jambi sesuai keahlian, pendidikan, dan lokasi.',
            'canonical' => route('jobs.index'),
            'og_type' => 'website',
        ];
    }

    /**
     * @return array{title: string, description: string, canonical: string, og_type: string, breadcrumbs_jsonld: array<string, mixed>}
     */
    public function forCity(string $citySlug, string $cityName, int $activeCount): array
    {
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Cari Loker', 'url' => route('jobs.index')],
            ['label' => $cityName, 'url' => route('jobs.city', $citySlug)],
        ];

        $countPrefix = $activeCount > 0 ? "Tersedia {$activeCount} " : 'Daftar ';

        return [
            'title' => "Lowongan Kerja {$cityName} Terbaru | KerjaJambi",
            'description' => "{$countPrefix}lowongan kerja terbaru di {$cityName}, Provinsi Jambi. Temukan peluang karier resmi di berbagai kecamatan dan kategori tanpa pungutan biaya.",
            'canonical' => route('jobs.city', $citySlug),
            'og_type' => 'website',
            'breadcrumbs_jsonld' => $this->buildBreadcrumbSchema($breadcrumbs),
        ];
    }

    /**
     * @return array{title: string, description: string, canonical: string, og_type: string, breadcrumbs_jsonld: array<string, mixed>}
     */
    public function forCategory(JobCategory $category): array
    {
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Cari Loker', 'url' => route('jobs.index')],
            ['label' => $category->name, 'url' => route('jobs.category', $category->slug)],
        ];

        return [
            'title' => $category->seo_title ?: "Lowongan Kerja {$category->name} di Jambi | KerjaJambi",
            'description' => $category->seo_description ?: "Daftar lowongan kerja bidang {$category->name} terbaru di Kota Jambi dan area penyangga.",
            'canonical' => route('jobs.category', $category->slug),
            'og_type' => 'website',
            'breadcrumbs_jsonld' => $this->buildBreadcrumbSchema($breadcrumbs),
        ];
    }

    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical: string,
     *     og_type: string,
     *     breadcrumbs_jsonld: array<string, mixed>,
     *     job_posting_jsonld: ?array<string, mixed>
     * }
     */
    public function forJobDetail(Job $job): array
    {
        $companyName = $job->company?->name ?? 'Perusahaan Jambi';
        $locationLabel = $job->shortLocation();

        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Cari Loker', 'url' => route('jobs.index')],
            ['label' => $job->title, 'url' => route('jobs.show', $job->slug)],
        ];

        $plainDescription = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $job->description)) ?? ''), 155);

        return [
            'title' => "{$job->title} di {$companyName} ({$locationLabel}) | KerjaJambi",
            'description' => $plainDescription !== '' ? $plainDescription : "Informasi lowongan {$job->title} di {$companyName}, {$locationLabel}.",
            'canonical' => route('jobs.show', $job->slug),
            'og_type' => 'article',
            'breadcrumbs_jsonld' => $this->buildBreadcrumbSchema($breadcrumbs),
            'job_posting_jsonld' => $this->buildJobPostingSchema($job),
        ];
    }

    /**
     * @param  list<array{label: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function buildBreadcrumbSchema(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    /**
     * Build Google JobPosting JSON-LD strictly from database fields.
     * Returns null when job is expired or not published.
     *
     * @return ?array<string, mixed>
     */
    public function buildJobPostingSchema(Job $job): ?array
    {
        if ($job->status !== JobStatus::Published || $job->isCurrentlyExpired()) {
            return null;
        }

        $descriptionParts = array_filter([
            $job->description,
            $job->responsibilities ? "Tanggung Jawab:\n".$job->responsibilities : null,
            $job->requirements ? "Kualifikasi:\n".$job->requirements : null,
        ]);

        $schema = [
            '@context' => 'https://schema.org/',
            '@type' => 'JobPosting',
            'title' => $job->title,
            'description' => nl2br(e(implode("\n\n", $descriptionParts))),
            'datePosted' => ($job->published_at ?? $job->created_at)?->toIso8601String(),
            'employmentType' => $this->mapEmploymentType($job->job_type),
            'hiringOrganization' => array_filter([
                '@type' => 'Organization',
                'name' => $job->company?->name ?? 'Perusahaan Lokal Jambi',
                'sameAs' => $job->company?->website,
            ]),
            'jobLocation' => [
                '@type' => 'Place',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => implode(', ', array_filter([
                        $job->address ?: ($job->company?->address ?? null),
                        $job->village ? 'Kel./Desa '.$job->village : null,
                    ])) ?: 'Provinsi Jambi',
                    'addressLocality' => $job->district
                        ? ($job->district->city ? "{$job->district->name}, {$job->district->city}" : $job->district->name)
                        : 'Kota Jambi',
                    'addressRegion' => 'Jambi',
                    'addressCountry' => 'ID',
                ],
            ],
        ];

        if ($job->expires_at !== null) {
            $schema['validThrough'] = $job->expires_at->toIso8601String();
        }

        if ($job->work_system === WorkSystem::Remote) {
            $schema['jobLocationType'] = 'TELECOMMUTE';
            $schema['applicantLocationRequirements'] = [
                '@type' => 'Country',
                'name' => 'ID',
            ];
        }

        if ($job->salary_disclosed && ($job->salary_min !== null || $job->salary_max !== null)) {
            $value = [
                '@type' => 'QuantitativeValue',
                'unitText' => 'MONTH',
            ];

            if ($job->salary_min !== null && $job->salary_max !== null && $job->salary_max > $job->salary_min) {
                $value['minValue'] = $job->salary_min;
                $value['maxValue'] = $job->salary_max;
            } else {
                $value['value'] = $job->salary_min ?? $job->salary_max;
            }

            $schema['baseSalary'] = [
                '@type' => 'MonetaryAmount',
                'currency' => 'IDR',
                'value' => $value,
            ];
        }

        return $schema;
    }

    private function mapEmploymentType(?JobType $jobType): string
    {
        return match ($jobType) {
            JobType::FullTime => 'FULL_TIME',
            JobType::PartTime => 'PART_TIME',
            JobType::Internship => 'INTERN',
            JobType::Contract, JobType::Freelance => 'CONTRACTOR',
            default => 'FULL_TIME',
        };
    }
}
