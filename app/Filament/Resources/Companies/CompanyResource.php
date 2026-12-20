<?php

namespace App\Filament\Resources\Companies;

use App\Enums\CompanyVerificationStatus;
use App\Filament\Resources\Companies\Pages\ManageCompanies;
use App\Models\Company;
use App\Models\District;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Perusahaan';

    protected static ?string $modelLabel = 'Perusahaan';

    protected static ?string $pluralModelLabel = 'Perusahaan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Perusahaan')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?Company $record): void {
                        if ($record === null && filled($state) && blank($get('slug'))) {
                            $set('slug', Str::slug($state).'-'.Str::lower(Str::random(4)));
                        }
                    }),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                FileUpload::make('logo')
                    ->label('Logo Perusahaan')
                    ->disk('public')
                    ->directory('company-logos')
                    ->image()
                    ->maxSize(2048),
                Select::make('district_id')
                    ->label('Kecamatan (Kab. / Kota)')
                    ->options(fn (): array => District::query()
                        ->active()
                        ->orderBy('city')
                        ->orderBy('name')
                        ->get()
                        ->mapWithKeys(fn (District $d): array => [$d->id => "{$d->name} ({$d->city})"])
                        ->all())
                    ->searchable(),
                TextInput::make('village')->label('Kelurahan / Desa')->maxLength(150),
                TextInput::make('phone')->label('Telepon / WhatsApp')->maxLength(50),
                TextInput::make('email')->label('Email')->email()->maxLength(150),
                TextInput::make('website')->label('Website')->url()->maxLength(255),
                TextInput::make('instagram')->label('Instagram')->maxLength(100),
                Select::make('verification_status')
                    ->label('Status Verifikasi')
                    ->options(collect(CompanyVerificationStatus::cases())->mapWithKeys(fn (CompanyVerificationStatus $s) => [$s->value => $s->label()]))
                    ->default(CompanyVerificationStatus::Unverified->value)
                    ->required(),
                Textarea::make('address')->label('Alamat')->rows(2),
                Textarea::make('description')->label('Deskripsi')->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Perusahaan')->searchable()->sortable(),
                TextColumn::make('district.name')->label('Kecamatan')->sortable(),
                TextColumn::make('verification_status')
                    ->label('Verifikasi')
                    ->badge()
                    ->formatStateUsing(fn (CompanyVerificationStatus $state): string => $state->label())
                    ->color(fn (CompanyVerificationStatus $state): string => $state->color()),
                TextColumn::make('created_at')->label('Terdaftar')->dateTime('d M Y'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCompanies::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
