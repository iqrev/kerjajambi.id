<?php

namespace App\Filament\Resources\Sponsors;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Filament\Resources\Sponsors\Pages\ManageSponsors;
use App\Models\Sponsor;
use App\Services\Sponsor\SponsorStatusService;
use BackedEnum;
use Filament\Actions\Action;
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
            ->paginated(false)
            ->searchable()
            ->recordUrl(fn (): ?string => null)
            ->recordAction(fn (): ?string => null)
            ->records(function (?string $search = null, array $filters = []): array {
                $grouped = Sponsor::query()
                    ->orderByDesc('start_at')
                    ->get()
                    ->groupBy(fn (Sponsor $sponsor): string => $sponsor->placement->value);

                $placementFilter = $filters['placement']['value'] ?? null;
                $statusFilter = $filters['status']['value'] ?? null;
                $needle = filled($search) ? mb_strtolower(trim($search)) : null;

                $records = [];

                foreach (SponsorPlacement::cases() as $placement) {
                    if ($placementFilter !== null && $placementFilter !== '' && $placement->value !== $placementFilter) {
                        continue;
                    }

                    $sponsors = $grouped->get($placement->value);

                    if ($sponsors === null || $sponsors->isEmpty()) {
                        $row = [
                            'sponsor_id' => null,
                            'is_active' => false,
                            'name' => null,
                            'placement' => $placement,
                            'placement_label' => $placement->label(),
                            'status_value' => 'empty',
                            'status_label' => 'Kosong',
                            'status_color' => 'gray',
                            'price' => null,
                            'impressions_count' => null,
                            'clicks_count' => null,
                            'ctr' => null,
                            'start_at' => null,
                            'end_at' => null,
                        ];

                        if (static::matchesTableFilters($row, $statusFilter, $needle)) {
                            $records["empty-{$placement->value}"] = $row;
                        }

                        continue;
                    }

                    foreach ($sponsors as $sponsor) {
                        $row = [
                            'sponsor_id' => $sponsor->id,
                            'is_active' => $sponsor->status === SponsorStatus::Active,
                            'name' => $sponsor->name,
                            'placement' => $placement,
                            'placement_label' => $placement->label(),
                            'status_value' => $sponsor->status->value,
                            'status_label' => $sponsor->status->label(),
                            'status_color' => $sponsor->status->color(),
                            'price' => $sponsor->price,
                            'impressions_count' => $sponsor->impressions_count,
                            'clicks_count' => $sponsor->clicks_count,
                            'ctr' => $sponsor->ctrPercentage(),
                            'start_at' => $sponsor->start_at,
                            'end_at' => $sponsor->end_at,
                        ];

                        if (static::matchesTableFilters($row, $statusFilter, $needle)) {
                            $records["sponsor-{$sponsor->id}"] = $row;
                        }
                    }
                }

                return $records;
            })
            ->columns([
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->disabled(fn (array $record): bool => $record['sponsor_id'] === null || ! (auth()->user()?->isAdmin() ?? false))
                    ->updateStateUsing(function (array $record, bool $state, SponsorStatusService $statusService): bool {
                        if ($record['sponsor_id'] === null) {
                            return false;
                        }

                        $sponsor = Sponsor::find($record['sponsor_id']);

                        if (! $sponsor instanceof Sponsor) {
                            return false;
                        }

                        $statusService->setActive($sponsor, $state, auth()->user());

                        return $state;
                    }),
                TextColumn::make('placement')
                    ->label('Penempatan')
                    ->badge()
                    ->formatStateUsing(fn (SponsorPlacement $state): string => $state->label())
                    ->color(fn (SponsorPlacement $state): string => $state->color()),
                TextColumn::make('name')
                    ->label('Nama Sponsor atau Partner')
                    ->placeholder('Belum ada sponsor'),
                TextColumn::make('status_label')
                    ->label('Status')
                    ->badge()
                    ->color(fn (array $record): string => $record['status_color']),
                TextColumn::make('price')
                    ->label('Nilai')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-'),
                TextColumn::make('impressions_count')
                    ->label('Tayangan')
                    ->numeric(locale: 'id')
                    ->placeholder('-')
                    ->alignEnd(),
                TextColumn::make('clicks_count')
                    ->label('Klik')
                    ->numeric(locale: 'id')
                    ->placeholder('-')
                    ->alignEnd(),
                TextColumn::make('ctr')
                    ->label('CTR')
                    ->placeholder('-')
                    ->alignEnd(),
                TextColumn::make('start_at')
                    ->label('Mulai')
                    ->dateTime('d M Y')
                    ->placeholder('-'),
                TextColumn::make('end_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y')
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('placement')
                    ->label('Penempatan')
                    ->options(collect(SponsorPlacement::cases())->mapWithKeys(fn (SponsorPlacement $p) => [$p->value => $p->label()])),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        ...collect(SponsorStatus::cases())->mapWithKeys(fn (SponsorStatus $s) => [$s->value => $s->label()])->all(),
                        'empty' => 'Kosong',
                    ]),
            ])
            ->recordActions([
                Action::make('fill')
                    ->label('Isi Sponsor')
                    ->icon(Heroicon::OutlinedPlus)
                    ->color('primary')
                    ->visible(fn (array $record): bool => $record['sponsor_id'] === null && (auth()->user()?->isAdmin() ?? false))
                    ->fillForm(fn (array $record): array => [
                        'placement' => $record['placement']->value,
                        'price' => 0,
                    ])
                    ->schema(fn (Schema $schema): Schema => static::form($schema))
                    ->action(function (array $data): void {
                        Sponsor::create([
                            ...$data,
                            'status' => SponsorStatus::Paused->value,
                        ]);
                    }),
                Action::make('edit')
                    ->label('Ubah')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->visible(fn (array $record): bool => $record['sponsor_id'] !== null && (auth()->user()?->isAdmin() ?? false))
                    ->fillForm(function (array $record): array {
                        $sponsor = Sponsor::findOrFail($record['sponsor_id']);

                        return [
                            'name' => $sponsor->name,
                            'description' => $sponsor->description,
                            'logo' => $sponsor->logo,
                            'banner' => $sponsor->banner,
                            'placement' => $sponsor->placement->value,
                            'destination_url' => $sponsor->destination_url,
                            'price' => $sponsor->price,
                            'start_at' => $sponsor->start_at,
                            'end_at' => $sponsor->end_at,
                        ];
                    })
                    ->schema(fn (Schema $schema): Schema => static::form($schema))
                    ->action(function (array $record, array $data): void {
                        $sponsor = Sponsor::findOrFail($record['sponsor_id']);
                        $sponsor->update($data);
                    }),
                Action::make('delete')
                    ->label('Hapus')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (array $record): bool => $record['sponsor_id'] !== null && (auth()->user()?->isAdmin() ?? false))
                    ->action(function (array $record): void {
                        Sponsor::find($record['sponsor_id'])?->delete();
                    }),
            ]);
    }

    /**
     * @param  array<string, mixed>  $row
     */
    protected static function matchesTableFilters(array $row, ?string $statusFilter, ?string $needle): bool
    {
        if ($statusFilter !== null && $statusFilter !== '' && $row['status_value'] !== $statusFilter) {
            return false;
        }

        if ($needle !== null) {
            $haystack = mb_strtolower(trim(($row['name'] ?? '').' '.$row['placement_label'].' '.$row['status_label']));

            if (! str_contains($haystack, $needle)) {
                return false;
            }
        }

        return true;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSponsors::route('/'),
        ];
    }
}
