<?php

namespace App\Filament\Resources\Sponsors;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Filament\Resources\Sponsors\Pages\ManageSponsors;
use App\Models\Sponsor;
use App\Services\Sponsor\SponsorStatusService;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class SponsorResource extends Resource
{
    protected static ?string $model = Sponsor::class;

    protected static string|UnitEnum|null $navigationGroup = 'Bisnis & Sponsor';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Sponsor & Partner';

    protected static ?string $modelLabel = 'Sponsor';

    protected static ?string $pluralModelLabel = 'Sponsor & Partner';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Sponsor atau Partner')
                    ->required()
                    ->maxLength(160),
                Textarea::make('description')
                    ->label('Informasi Sponsor atau Partner')
                    ->rows(3)
                    ->maxLength(1000)
                    ->columnSpanFull(),
                FileUpload::make('logo')
                    ->label('Logo Sponsor atau Partner')
                    ->disk('public')
                    ->directory('sponsors')
                    ->image()
                    ->maxSize(2048),
                FileUpload::make('banner')
                    ->label('Banner Sponsor atau Partner')
                    ->disk('public')
                    ->directory('sponsors')
                    ->image()
                    ->maxSize(2048),
                Select::make('placement')
                    ->label('Penempatan')
                    ->options(collect(SponsorPlacement::cases())->mapWithKeys(fn (SponsorPlacement $p) => [$p->value => $p->label()]))
                    ->default(SponsorPlacement::Homepage->value)
                    ->required(),
                TextInput::make('destination_url')
                    ->label('URL Tujuan')
                    ->url()
                    ->required()
                    ->maxLength(255),
                TextInput::make('price')
                    ->label('Harga (IDR)')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->required(),
                DateTimePicker::make('start_at')
                    ->label('Mulai Tayang')
                    ->required(),
                DateTimePicker::make('end_at')
                    ->label('Selesai Tayang')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('start_at', 'desc')
            ->columns([
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->state(fn (Sponsor $record): bool => $record->status === SponsorStatus::Active)
                    ->updateStateUsing(function (Sponsor $record, bool $state, SponsorStatusService $statusService): bool {
                        $statusService->setActive($record, $state, auth()->user());

                        return $state;
                    })
                    ->authorize('update'),
                TextColumn::make('name')
                    ->label('Nama Sponsor atau Partner')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('placement')
                    ->label('Penempatan')
                    ->badge()
                    ->formatStateUsing(fn (SponsorPlacement $state): string => $state->label())
                    ->color(fn (SponsorPlacement $state): string => $state->color()),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (SponsorStatus $state): string => $state->label())
                    ->color(fn (SponsorStatus $state): string => $state->color()),
                TextColumn::make('price')
                    ->label('Nilai')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('impressions_count')
                    ->label('Tayangan')
                    ->numeric(locale: 'id')
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('clicks_count')
                    ->label('Klik')
                    ->numeric(locale: 'id')
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('ctr')
                    ->label('CTR')
                    ->state(fn (Sponsor $record): string => $record->ctrPercentage())
                    ->alignEnd(),
                TextColumn::make('start_at')
                    ->label('Mulai')
                    ->dateTime('d M Y')
                    ->sortable(),
                TextColumn::make('end_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('placement')
                    ->label('Penempatan')
                    ->options(collect(SponsorPlacement::cases())->mapWithKeys(fn (SponsorPlacement $p) => [$p->value => $p->label()])),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(SponsorStatus::cases())->mapWithKeys(fn (SponsorStatus $s) => [$s->value => $s->label()])),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSponsors::route('/'),
        ];
    }
}
