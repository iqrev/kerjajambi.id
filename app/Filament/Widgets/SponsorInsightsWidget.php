<?php

namespace App\Filament\Widgets;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Models\Sponsor;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class SponsorInsightsWidget extends TableWidget
{
    protected static ?int $sort = 9;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function table(Table $table): Table
    {
        $thirtyDaysAgo = now()->subDays(30);

        return $table
            ->heading('Insight Performa Space Iklan')
            ->description('Data tayangan, klik, dan rasio klik (CTR) per sponsor dan posisi iklan untuk laporan ke calon sponsor.')
            ->query(
                Sponsor::query()
                    ->withCount([
                        'events as impressions_30d' => fn ($query) => $query
                            ->where('event_type', 'impression')
                            ->where('created_at', '>=', $thirtyDaysAgo),
                        'events as clicks_30d' => fn ($query) => $query
                            ->where('event_type', 'click')
                            ->where('created_at', '>=', $thirtyDaysAgo),
                    ])
                    ->orderByDesc('impressions_count')
                    ->orderByDesc('clicks_count')
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Sponsor / Pengiklan')
                    ->weight('semibold')
                    ->limit(35),
                TextColumn::make('placement')
                    ->label('Posisi Iklan')
                    ->badge()
                    ->formatStateUsing(fn (SponsorPlacement $state): string => $state->label())
                    ->color('info'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (SponsorStatus $state): string => $state->label())
                    ->color(fn (SponsorStatus $state): string => $state->color()),
                TextColumn::make('impressions_30d')
                    ->label('Tayangan (30 Hari)')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('clicks_30d')
                    ->label('Klik (30 Hari)')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('impressions_count')
                    ->label('Total Tayangan')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('clicks_count')
                    ->label('Total Klik')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('ctr')
                    ->label('CTR')
                    ->state(fn (Sponsor $record): string => $record->ctrPercentage())
                    ->alignEnd(),
            ])
            ->emptyStateHeading('Belum ada data sponsor')
            ->emptyStateDescription('Tambahkan sponsor di menu Sponsor untuk mulai merekam data tayangan dan klik iklan.')
            ->paginated(false);
    }
}
