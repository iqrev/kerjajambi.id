<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class CleanTempFilesCommand extends Command
{
    protected $signature = 'files:clean-temp';

    protected $description = 'Bersihkan berkas unggahan sementara yang berumur lebih dari 24 jam';

    public function handle(): int
    {
        $cutoff = now()->subHours(24)->getTimestamp();
        $deleted = 0;

        foreach ([
            storage_path('app/private/livewire-tmp'),
            storage_path('app/livewire-tmp'),
        ] as $directory) {
            if (! is_dir($directory)) {
                continue;
            }

            foreach (File::allFiles($directory) as $file) {
                if ($file->getMTime() <= $cutoff) {
                    File::delete($file->getPathname());
                    $deleted++;
                }
            }
        }

        $this->info("Berhasil menghapus {$deleted} file sementara.");

        return self::SUCCESS;
    }
}
