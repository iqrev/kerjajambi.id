<?php

namespace Database\Seeders;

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

                if (! isset($companyIds[$companySlug], $categoryIds[$categorySlug], $districtIds[$districtSlug])) {
                    throw new RuntimeException("Relasi data lowongan tidak ditemukan untuk slug {$item['slug']}.");
                }

                Job::query()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        ...$item,
                        'company_id' => $companyIds[$companySlug],
                        'category_id' => $categoryIds[$categorySlug],
                        'district_id' => $districtIds[$districtSlug],
                    ]
                );
            }

            foreach ($data['sponsors'] as $item) {
                $placement = $item['placement'];
                unset($item['placement']);

                Sponsor::query()->updateOrCreate(['placement' => $placement], $item);
            }
        });
    }
}
