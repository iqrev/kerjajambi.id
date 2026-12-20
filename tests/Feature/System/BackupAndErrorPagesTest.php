<?php

namespace Tests\Feature\System;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BackupAndErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_404_error_page_renders_cleanly_in_indonesian(): void
    {
        $response = $this->get('/halaman-yang-tidak-ada-sama-sekali');
        $response->assertNotFound();
        $response->assertSee('Halaman Tidak Ditemukan');
        $response->assertSee('Cari Loker Aktif');
        $this->assertStringNotContainsString('—', (string) $response->getContent());
        $this->assertStringNotContainsString('–', (string) $response->getContent());
    }

    public function test_db_backup_command_creates_private_backup_and_prunes_old_files(): void
    {
        $backupDir = storage_path('app/private/backups');
        File::ensureDirectoryExists($backupDir);

        $staleFile = "{$backupDir}/db-stale-test.json";
        File::put($staleFile, '{}');
        touch($staleFile, now()->subDays(10)->getTimestamp());

        $this->artisan('db:backup --keep=7')->assertExitCode(0);

        $this->assertFileDoesNotExist($staleFile);

        $files = File::files($backupDir);
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            if (str_starts_with($file->getFilename(), 'db-')) {
                File::delete($file->getPathname());
            }
        }
    }
}
