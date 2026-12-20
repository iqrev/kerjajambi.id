<?php

namespace App\Console\Commands;

use App\Enums\CvProcessingStatus;
use App\Models\CvGeneration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PurgeExpiredCvDataCommand extends Command
{
    protected $signature = 'cv:purge-expired';

    protected $description = 'Hapus file fisik CV dan payload input manual yang telah melewati masa retensi 24 jam tanpa menghapus data transaksi';

    public function handle(): int
    {
        $disk = Storage::disk('private_cv');
        $purgedCount = 0;

        CvGeneration::query()
            ->whereNotNull('data_expires_at')
            ->where('data_expires_at', '<=', now())
            ->where(function ($query): void {
                $query->whereNotNull('original_file_path')
                    ->orWhereNotNull('output_file_path')
                    ->orWhereNotNull('manual_input_payload')
                    ->orWhere('processing_status', CvProcessingStatus::Completed->value);
            })
            ->chunkById(100, function ($records) use ($disk, &$purgedCount): void {
                foreach ($records as $record) {
                    DB::transaction(function () use ($record, $disk, &$purgedCount): void {
                        if (filled($record->original_file_path) && $disk->exists((string) $record->original_file_path)) {
                            $disk->delete((string) $record->original_file_path);
                        }

                        if (filled($record->output_file_path) && $disk->exists((string) $record->output_file_path)) {
                            $disk->delete((string) $record->output_file_path);
                        }

                        $record->original_file_path = null;
                        $record->output_file_path = null;
                        $record->manual_input_payload = null;

                        if ($record->processing_status === CvProcessingStatus::Completed) {
                            $record->processing_status = CvProcessingStatus::Expired;
                        }

                        $record->save();
                        $purgedCount++;
                    });
                }
            });

        $this->info("Berhasil membersihkan {$purgedCount} data CV kedaluwarsa.");

        return self::SUCCESS;
    }
}
