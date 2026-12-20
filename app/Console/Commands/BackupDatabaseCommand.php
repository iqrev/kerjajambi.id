<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Throwable;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'db:backup {--keep=7 : Jumlah hari retensi file backup}';

    protected $description = 'Membuat backup database ke direktori privat dan membersihkan backup lama.';

    public function handle(): int
    {
        $backupDir = storage_path('app/private/backups');
        File::ensureDirectoryExists($backupDir);

        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");
        $timestamp = now()->format('Y-m-d_H-i-s');

        if ($driver === 'sqlite') {
            $dbPath = (string) config("database.connections.{$connection}.database");
            if ($dbPath === ':memory:' || ! is_file($dbPath)) {
                $targetPath = "{$backupDir}/db-{$timestamp}.json";
                $this->writeJsonSnapshot($targetPath);
            } else {
                $targetPath = "{$backupDir}/db-{$timestamp}.sqlite";
                File::copy($dbPath, $targetPath);
            }
        } else {
            $targetPath = "{$backupDir}/db-{$timestamp}.json";
            $this->writeJsonSnapshot($targetPath);
        }

        $keepDays = max(1, (int) $this->option('keep'));
        $cutoff = now()->subDays($keepDays)->getTimestamp();
        $deleted = 0;

        foreach (File::files($backupDir) as $file) {
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
                $deleted++;
            }
        }

        $this->info("Backup tersimpan: {$targetPath} (dihapus {$deleted} backup lama).");

        return self::SUCCESS;
    }

    private function writeJsonSnapshot(string $targetPath): void
    {
        $tables = Schema::getTableListing();
        $snapshot = [
            'generated_at' => now()->toIso8601String(),
            'tables' => [],
        ];

        foreach ($tables as $rawTable) {
            $table = str_contains($rawTable, '.') ? explode('.', $rawTable, 2)[1] : $rawTable;
            if (in_array($table, ['sessions', 'cache', 'cache_locks', 'queue_jobs', 'queue_job_batches'], true)) {
                continue;
            }

            try {
                $snapshot['tables'][$table] = DB::table($table)->get()->all();
            } catch (Throwable) {
                continue;
            }
        }

        File::put($targetPath, json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
