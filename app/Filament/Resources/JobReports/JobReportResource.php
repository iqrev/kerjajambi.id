<?php

namespace App\Filament\Resources\JobReports;

use App\Enums\JobReportCategory;
use App\Enums\JobReportStatus;
use App\Enums\JobStatus;
use App\Filament\Resources\JobReports\Pages\ManageJobReports;
use App\Models\JobReport;
use App\Services\Audit\AuditLogService;
use App\Services\Job\JobPublishingService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class JobReportResource extends Resource
{
    protected static ?string $model = JobReport::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Laporan Loker';

    protected static ?string $modelLabel = 'Laporan Loker';

    protected static ?string $pluralModelLabel = 'Laporan Loker';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    public static function getNavigationBadge(): ?string
    {
        $count = JobReport::query()->where('status', JobReportStatus::Open)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->label('Status Laporan')
                    ->options(collect(JobReportStatus::cases())->mapWithKeys(fn (JobReportStatus $s) => [$s->value => $s->label()]))
                    ->required(),
                Textarea::make('admin_notes')
                    ->label('Catatan Tindak Lanjut')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('job.title')->label('Lowongan')->searchable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->formatStateUsing(fn (JobReportCategory $state): string => $state->label()),
                TextColumn::make('description')->label('Keterangan')->limit(60),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (JobReportStatus $state): string => $state->label())
                    ->color(fn (JobReportStatus $state): string => $state->color()),
                TextColumn::make('created_at')->label('Dilaporkan')->dateTime('d M Y H:i'),
            ])
            ->recordActions([
                Action::make('resolve_report')
                    ->label('Tandai Selesai')
                    ->color('success')
                    ->icon(Heroicon::OutlinedCheck)
                    ->visible(fn (JobReport $record): bool => $record->status === JobReportStatus::Open)
                    ->schema([
                        Textarea::make('admin_notes')->label('Catatan Admin')->rows(2),
                    ])
                    ->action(function (JobReport $record, array $data, AuditLogService $audit): void {
                        $old = $record->only(['status', 'admin_notes']);
                        $record->update([
                            'status' => JobReportStatus::Resolved,
                            'admin_notes' => $data['admin_notes'] ?? null,
                            'resolved_at' => now(),
                        ]);
                        $audit->record('job_report.resolved', $record, $old, $record->only(['status', 'admin_notes']), auth()->user());
                    }),
                Action::make('reject_report')
                    ->label('Tolak Laporan')
                    ->color('gray')
                    ->icon(Heroicon::OutlinedXMark)
                    ->visible(fn (JobReport $record): bool => $record->status === JobReportStatus::Open)
                    ->action(function (JobReport $record, AuditLogService $audit): void {
                        $old = $record->only(['status']);
                        $record->update([
                            'status' => JobReportStatus::Rejected,
                            'resolved_at' => now(),
                        ]);
                        $audit->record('job_report.rejected', $record, $old, $record->only(['status']), auth()->user());
                    }),
                Action::make('expire_reported_job')
                    ->label('Nonaktifkan Loker')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (JobReport $record): bool => $record->job && $record->job->status !== JobStatus::Expired)
                    ->action(function (JobReport $record, JobPublishingService $service): void {
                        if ($record->job) {
                            $service->markExpired($record->job, auth()->user());
                        }
                    }),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageJobReports::route('/'),
        ];
    }
}
