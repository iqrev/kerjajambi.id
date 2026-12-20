<?php

namespace App\Filament\Widgets;

use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\UserRole;
use App\Models\Job;
use App\Services\Job\JobPublishingService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Throwable;

class PendingModerationJobsWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Antrian Moderasi Lowongan';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Job::query()
                    ->where('status', JobStatus::PendingReview)
                    ->with(['company', 'district', 'category'])
                    ->orderBy('created_at')
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Posisi')
                    ->searchable(),
                TextColumn::make('company.name')
                    ->label('Perusahaan'),
                TextColumn::make('district.name')
                    ->label('Wilayah')
                    ->description(fn (Job $record): ?string => $record->district?->city),
                TextColumn::make('source_type')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (JobSourceType $state): string => $state->label()),
                TextColumn::make('created_at')
                    ->label('Diajukan')
                    ->since(),
            ])
            ->recordActions([
                Action::make('approve_publish')
                    ->label('Approve & Publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Job $record, JobPublishingService $service): void {
                        abort_unless(static::canView(), 403);

                        try {
                            $service->approveAndPublish($record, auth()->user());

                            Notification::make()
                                ->title('Lowongan berhasil dipublikasikan')
                                ->success()
                                ->send();
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Gagal mempublikasikan lowongan: '.$e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->schema([
                        Textarea::make('reason')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->minLength(5)
                            ->maxLength(500)
                            ->rows(3),
                    ])
                    ->action(function (Job $record, array $data, JobPublishingService $service): void {
                        abort_unless(static::canView(), 403);

                        try {
                            $service->reject($record, (string) $data['reason'], auth()->user());

                            Notification::make()
                                ->title('Lowongan ditolak')
                                ->warning()
                                ->send();
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Gagal menolak lowongan: '.$e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->emptyStateHeading('Antrian moderasi bersih')
            ->emptyStateDescription('Semua kiriman lowongan sudah ditinjau.');
    }
}
