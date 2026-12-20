<?php

namespace App\Console\Commands;

use App\Services\Job\JobExpiryService;
use Illuminate\Console\Command;

class ExpireFeaturedJobsCommand extends Command
{
    protected $signature = 'jobs:expire-featured';

    protected $description = 'Menonaktifkan status unggulan (featured) yang masa berlakunya berakhir.';

    public function handle(JobExpiryService $expiryService): int
    {
        $count = $expiryService->expireFeaturedPackages();
        $this->info("Berhasil menonaktifkan {$count} penempatan unggulan yang berakhir.");

        return self::SUCCESS;
    }
}
