<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\SearchLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopSearchKeywordsWidget extends TableWidget
{
    protected static ?int $sort = 8;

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
            ->heading('Insight Pencarian Pelamar')
            ->description('Kata kunci yang paling sering dicari di situs dan status ketersediaan lokernya.')
            ->query(
                SearchLog::query()
                    ->whereNotNull('query')
                    ->where('query', '!=', '')
                    ->selectRaw('MIN(id) as id, LOWER(query) as keyword, COUNT(*) as hits, MAX(results_count) as last_results')
                    ->groupByRaw('LOWER(query)')
                    ->orderByDesc('hits')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('keyword')
                    ->label('Kata Kunci Dicari')
                    ->weight('semibold'),
                TextColumn::make('hits')
                    ->label('Jumlah Pencarian')
                    ->suffix(' kali')
                    ->alignEnd(),
                TextColumn::make('last_results')
                    ->label('Hasil Loker Terakhir')
                    ->numeric(locale: 'id')
                    ->alignEnd(),
                TextColumn::make('status_ketersediaan')
                    ->label('Status')
                    ->badge()
                    ->state(fn (SearchLog $record): string => ((int) $record->last_results) > 0 ? 'Tersedia' : 'Belum Ada Loker')
                    ->color(fn (SearchLog $record): string => ((int) $record->last_results) > 0 ? 'success' : 'warning'),
            ])
            ->emptyStateHeading('Belum ada riwayat pencarian')
            ->emptyStateDescription('Kata kunci pencarian pelamar akan tercatat otomatis di sini.')
            ->paginated(false);
    }
}
