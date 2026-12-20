<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\Job;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopPerformingJobsWidget extends TableWidget
{
    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Performa Loker Teratas')
            ->description('Lowongan aktif dengan jumlah tayangan dan klik lamar tertinggi.')
            ->query(
                Job::query()
                    ->active()
                    ->with(['company', 'category', 'district'])
                    ->orderByDesc('views_count')
                    ->orderByDesc('apply_clicks')
                    ->limit(8)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Posisi')
                    ->weight('semibold')
                    ->limit(40)
                    ->description(fn (Job $record): string => $record->company?->name ?? 'Perusahaan'),
                TextColumn::make('category.name')
                    ->label('Bidang')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('district.city')
                    ->label('Wilayah'),
                TextColumn::make('views_count')
                    ->label('Dilihat')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('apply_clicks')
                    ->label('Klik Lamar')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('ctr')
                    ->label('Rasio Klik')
                    ->state(function (Job $record): string {
                        if ($record->views_count <= 0) {
                            return '0%';
                        }

                        return number_format(($record->apply_clicks / $record->views_count) * 100, 1).'%';
                    })
                    ->alignEnd(),
                TextColumn::make('expires_at')
                    ->label('Berakhir')
                    ->date('d M Y')
                    ->placeholder('Tanpa batas'),
            ])
            ->recordActions([
                Action::make('view_public')
                    ->label('Lihat')
                    ->url(fn (Job $record): string => route('jobs.show', $record->slug))
                    ->openUrlInNewTab(),
            ])
            ->emptyStateHeading('Belum ada data performa loker')
            ->emptyStateDescription('Data tayangan dan klik lamar akan muncul setelah lowongan aktif dikunjungi pelamar.')
            ->paginated(false);
    }
}
