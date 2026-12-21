<?php

namespace Database\Seeders;

use App\Enums\JobStatus;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\Sponsor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductionContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            return;
        }

        $dataPath = database_path('seeders/data/production-content.json');
        $data = json_decode((string) file_get_contents($dataPath), true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data): void {
            foreach ($data['categories'] as $item) {
                JobCategory::query()->updateOrCreate(['slug' => $item['slug']], $item);
            }

            $districtIds = District::query()->pluck('id', 'slug');
            $categoryIds = JobCategory::query()->pluck('id', 'slug');
            $companyIds = [];

            foreach ($data['companies'] as $item) {
                $districtSlug = $item['district'];
                unset($item['district']);

                $item['district_id'] = $districtSlug !== null ? ($districtIds[$districtSlug] ?? null) : null;
                $company = Company::query()->updateOrCreate(['slug' => $item['slug']], $item);
                $companyIds[$company->slug] = $company->id;
            }

            foreach ($data['jobs'] as $item) {
                $companySlug = $item['company'];
                $categorySlug = $item['category'];
                $districtSlug = $item['district'];
                unset($item['company'], $item['category'], $item['district']);

                if (! isset($companyIds[$companySlug])) {
                    throw new RuntimeException("Perusahaan '{$companySlug}' tidak ditemukan untuk lowongan '{$item['slug']}'.");
                }

                if (! isset($categoryIds[$categorySlug])) {
                    throw new RuntimeException("Kategori '{$categorySlug}' tidak ditemukan untuk lowongan '{$item['slug']}'.");
                }

                if (! isset($districtIds[$districtSlug])) {
                    throw new RuntimeException("Kecamatan '{$districtSlug}' tidak ditemukan untuk lowongan '{$item['slug']}'.");
                }

                $job = Job::withTrashed()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        ...$item,
                        'company_id' => $companyIds[$companySlug],
                        'category_id' => $categoryIds[$categorySlug],
                        'district_id' => $districtIds[$districtSlug],
                    ]
                );

                if ($job->trashed()) {
                    $job->restore();
                }
            }

            $retiredJobSlugs = $data['retired_job_slugs'] ?? [];
            if ($retiredJobSlugs !== []) {
                Job::withTrashed()
                    ->whereIn('slug', $retiredJobSlugs)
                    ->update([
                        'status' => JobStatus::Expired->value,
                        'is_featured' => false,
                        'featured_until' => null,
                        'expires_at' => now(),
                        'updated_at' => now(),
                    ]);

                Job::withTrashed()
                    ->whereIn('slug', $retiredJobSlugs)
                    ->whereNull('deleted_at')
                    ->delete();
            }

            foreach ($data['sponsors'] as $item) {
                $placement = $item['placement'];
                unset($item['placement']);

                Sponsor::query()->updateOrCreate(['placement' => $placement], $item);
            }
        });
    }
}
