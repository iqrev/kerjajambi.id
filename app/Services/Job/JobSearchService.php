<?php

namespace App\Services\Job;

use App\Models\Job;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class JobSearchService
{
    /**
     * Search active jobs using location (city + district), category, education, job_type, salary_disclosed, and sort.
     *
     * @param  array<string, mixed>  $filters
     */
    public function search(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = Job::query()
            ->active()
            ->with(['company', 'category', 'district']);

        $keyword = trim((string) ($filters['q'] ?? ''));
        if ($keyword !== '') {
            $like = '%'.$keyword.'%';
            $query->where(function (Builder $sub) use ($like): void {
                $sub->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('village', 'like', $like)
                    ->orWhere('address', 'like', $like)
                    ->orWhereHas('company', fn (Builder $company) => $company->where('name', 'like', $like))
                    ->orWhereHas('district', fn (Builder $district) => $district->where('name', 'like', $like)->orWhere('city', 'like', $like));
            });
        }

        if (! empty($filters['city'])) {
            $citySlug = (string) $filters['city'];
            $query->whereHas('district', fn (Builder $q) => $q->where('city_slug', $citySlug));
        }

        if (! empty($filters['district'])) {
            $districtSlug = (string) $filters['district'];
            $query->whereHas('district', fn (Builder $q) => $q->where('slug', $districtSlug));
        }

        if (! empty($filters['category'])) {
            $categorySlug = (string) $filters['category'];
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
        }

        if (! empty($filters['education'])) {
            $query->where('education', (string) $filters['education']);
        }

        if (! empty($filters['job_type'])) {
            $query->where('job_type', (string) $filters['job_type']);
        }

        if (filter_var($filters['salary_disclosed'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $query->where('salary_disclosed', true)
                ->where(function (Builder $sub): void {
                    $sub->whereNotNull('salary_min')
                        ->orWhereNotNull('salary_max');
                });
        }

        match ($filters['sort'] ?? 'default') {
            'newest' => $query->orderByDesc('published_at')->orderByDesc('id'),
            'salary_desc' => $query->orderByDesc('salary_disclosed')
                ->orderByRaw('COALESCE(salary_max, salary_min, 0) DESC')
                ->orderByDesc('published_at'),
            default => $query->defaultListingOrder(),
        };

        return $query->paginate($perPage)->withQueryString();
    }
}
