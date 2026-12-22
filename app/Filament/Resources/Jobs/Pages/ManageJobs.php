<?php

namespace App\Filament\Resources\Jobs\Pages;

use App\Enums\JobStatus;
use App\Filament\Resources\Jobs\JobResource;
use App\Models\Job;
use App\Services\Audit\AuditLogService;
use App\Services\Job\BulkJobImportService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ManageJobs extends ManageRecords
{
    protected static string $resource = JobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('bulk_import')
                ->label('Impor CSV / JSON')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('gray')
                ->schema([
                    Select::make('target_status')
                        ->label('Status Awal Lowongan')
                        ->options(fn (): array => auth()->user()?->isAdmin()
                            ? [
                                JobStatus::PendingReview->value => 'Menunggu Moderasi (Pending Review)',
                                JobStatus::Published->value => 'Langsung Tayang (Published)',
                            ]
                            : [
                                JobStatus::PendingReview->value => 'Menunggu Moderasi (Pending Review)',
                            ])
                        ->default(JobStatus::PendingReview->value)
                        ->required(),
                    FileUpload::make('import_file')
                        ->label('Unggah File CSV atau JSON (Opsional)')
                        ->disk('local')
                        ->directory('tmp-imports')
                        ->acceptedFileTypes(['text/csv', 'text/plain', 'application/json', '.csv', '.json'])
                        ->maxSize(5120),
                    Textarea::make('raw_json')
                        ->label('Atau Tempel Teks JSON di Sini')
                        ->rows(8)
                        ->placeholder('[{"company_name": "...", "title": "..."}]'),
                    Toggle::make('preview_only')
                        ->label('Pratinjau saja, jangan simpan data')
                        ->default(true)
                        ->helperText('Periksa kelengkapan dan lokasi Jambi terlebih dahulu.'),
                ])
                ->action(function (array $data, BulkJobImportService $importer, AuditLogService $audit): void {
                    $status = JobStatus::tryFrom((string) ($data['target_status'] ?? '')) ?? JobStatus::PendingReview;
                    if (! auth()->user()?->isAdmin()) {
                        $status = JobStatus::PendingReview;
                    }

                    try {
                        $rows = [];
                        $filePath = $data['import_file'] ?? null;

                        if (is_string($filePath) && $filePath !== '' && Storage::disk('local')->exists($filePath)) {
                            $content = (string) Storage::disk('local')->get($filePath);
                            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                            $rows = $ext === 'json'
                                ? $importer->parseJsonContent($content)
                                : $importer->parseCsvContent($content);
                            Storage::disk('local')->delete($filePath);
                        } elseif (filled($data['raw_json'] ?? null)) {
                            $rows = $importer->parseJsonContent((string) $data['raw_json']);
                        } else {
                            Notification::make()
                                ->warning()
                                ->title('Tidak ada file CSV atau teks JSON yang dimasukkan.')
                                ->send();

                            return;
                        }

                        $preview = $importer->previewRows($rows);
                        if ($data['preview_only'] ?? true) {
                            $details = $preview['reasons'] === [] ? '' : "\n".implode("\n", $preview['reasons']);
                            Notification::make()
                                ->warning()
                                ->title("Pratinjau: {$preview['accepted']} diterima, {$preview['rejected']} ditolak dari {$preview['total']} baris.")
                                ->body($details !== '' ? $details : 'Semua baris memiliki judul, perusahaan, dan lokasi Jambi yang dapat dipastikan.')
                                ->persistent()
                                ->send();

                            return;
                        }

                        $result = $importer->importRows($rows, $status, auth()->id());

                        $audit->record(
                            action: 'job.bulk_imported',
                            // Bulk import targets Job records as a collection without one model ID.
                            model: new Job(),
                            oldValues: [],
                            newValues: array_merge($result, ['status' => $status->value]),
                            actor: auth()->user(),
                        );

                        Notification::make()
                            ->success()
                            ->title("Impor selesai: {$result['imported']} lowongan tersimpan, {$result['logos_saved']} logo diunduh, {$result['rejected']} baris ditolak karena data wajib atau lokasi.")
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->danger()
                            ->title('Impor gagal: '.$e->getMessage())
                            ->send();
                    }
                }),
            CreateAction::make()
                ->mutateDataUsing(function (array $data): array {
                    $data['created_by'] = auth()->id();

                    if (empty($data['slug']) && ! empty($data['title'])) {
                        $data['slug'] = Str::slug((string) $data['title']).'-'.Str::lower(Str::random(5));
                    }

                    $statusValue = $data['status'] instanceof JobStatus
                        ? $data['status']->value
                        : (string) ($data['status'] ?? '');

                    if ($statusValue === JobStatus::Published->value && empty($data['published_at'])) {
                        $data['published_at'] = now();
                    }

                    if (! empty($data['is_verified']) && empty($data['verified_at'])) {
                        $data['verified_at'] = now();
                    }

                    if (! empty($data['is_featured']) && empty($data['featured_until'])) {
                        $data['featured_until'] = now()->addDays(30);
                    }

                    return $data;
                })
                ->after(function (Job $record): void {
                    app(AuditLogService::class)->record(
                        action: 'job.created_admin',
                        model: $record,
                        oldValues: [],
                        newValues: $record->only(['title', 'status', 'company_id']),
                        actor: auth()->user(),
                    );
                }),
        ];
    }
}
