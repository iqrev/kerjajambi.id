<?php

namespace App\Console\Commands;

use App\Services\Job\JobExpiryService;
use Illuminate\Console\Command;

class ExpireJobsCommand extends Command
{
    protected $signature = 'jobs:expire';

    protected $description = 'Menandai lowongan yang melewati batas waktu sebagai kedaluwarsa.';

    public function handle(JobExpiryService $expiryService): int
    {
        $count = $expiryService->expireDueJobs();
        $this->info("Berhasil menandai {$count} lowongan kedaluwarsa.");

        return self::SUCCESS;
    }
}
