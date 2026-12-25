<?php

namespace App\Filament\Widgets;

use App\Enums\SponsorPlacement;
use App\Models\Sponsor;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class SponsorPlacementsWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Penempatan sponsor')
            ->records(function (): array {
                $sponsors = Sponsor::query()
                    ->orderByDesc('start_at')
                    ->get(['id', 'name', 'placement', 'status'])
                    ->unique(fn (Sponsor $sponsor): string => $sponsor->placement->value)
                    ->keyBy(fn (Sponsor $sponsor): string => $sponsor->placement->value);

                $records = [];

                foreach (SponsorPlacement::cases() as $placement) {
                    $sponsor = $sponsors->get($placement->value);

                    $records[$placement->value] = [
                        'placement' => $placement->label(),
                        'sponsor_name' => $sponsor?->name,
                        'status' => $sponsor?->status->label() ?? 'Kosong',
                        'status_color' => $sponsor?->status->color() ?? 'gray',
                    ];
                }

                return $records;
            })
            ->columns([
                TextColumn::make('placement')
                    ->label('Penempatan'),
                TextColumn::make('sponsor_name')
                    ->label('Sponsor')
                    ->placeholder('Belum ada sponsor'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (array $record): string => $record['status_color']),
            ]);
    }
}
