<?php

namespace App\Services\Job;

use App\Enums\JobStatus;
use App\Models\Job;
use Illuminate\Support\Facades\DB;

class JobExpiryService
{
    /**
     * Mark published jobs whose expires_at timestamp has passed as expired,
     * disabling featured placement while keeping public URLs intact.
     */
    public function expireDueJobs(): int
    {
        return DB::transaction(function (): int {
            return Job::query()
                ->where('status', JobStatus::Published)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->update([
                    'status' => JobStatus::Expired,
                    'is_featured' => false,
                    'updated_at' => now(),
                ]);
        });
    }

    /**
     * Disable featured placement on jobs whose featured_until timestamp has passed.
     */
    public function expireFeaturedPackages(): int
    {
        return DB::transaction(function (): int {
            return Job::query()
                ->where('is_featured', true)
                ->whereNotNull('featured_until')
                ->where('featured_until', '<=', now())
                ->update([
                    'is_featured' => false,
                    'updated_at' => now(),
                ]);
        });
    }
}
