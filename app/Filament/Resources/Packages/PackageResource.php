<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Models\Package;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static string|UnitEnum|null $navigationGroup = 'Bisnis & Sponsor';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Paket Pasang Loker';

    protected static ?string $modelLabel = 'Paket';

    protected static ?string $pluralModelLabel = 'Paket Pasang Loker';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama Paket')->required()->maxLength(100),
                TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true)->maxLength(100),
                TextInput::make('price')->label('Harga (Rp)')->numeric()->required()->minValue(0),
                TextInput::make('duration_days')->label('Durasi Tayang (Hari)')->numeric()->required()->default(30)->minValue(1),
                TextInput::make('priority_level')->label('Prioritas')->numeric()->required()->default(1)->minValue(1),
                TextInput::make('social_promo')->label('Promosi Media Sosial')->maxLength(255),
                TagsInput::make('features')->label('Daftar Fitur'),
                Toggle::make('is_featured')->label('Status Unggulan (Featured)'),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('priority_level')
            ->columns([
                TextColumn::make('name')->label('Nama Paket')->searchable()->sortable(),
                TextColumn::make('price')->label('Harga')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('duration_days')->label('Durasi')->suffix(' hari'),
                IconColumn::make('is_featured')->label('Featured')->boolean(),
                TextColumn::make('priority_level')->label('Prioritas')->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePackages::route('/'),
        ];
    }
}
