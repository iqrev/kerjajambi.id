<?php

namespace App\Filament\Resources\AiIngestions;

use App\Enums\AiIngestionInputType;
use App\Enums\ScamRiskLevel;
use App\Filament\Resources\AiIngestions\Pages\ManageAiIngestions;
use App\Models\AiIngestion;
use App\Models\Setting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class AiIngestionResource extends Resource
{
    protected static ?string $model = AiIngestion::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Riwayat Smart Ingest';

    protected static ?string $modelLabel = 'Riwayat Smart Ingest';

    protected static ?string $pluralModelLabel = 'Riwayat Smart Ingest';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function shouldRegisterNavigation(): bool
    {
        return Setting::isAiEnabled();
    }

    public static function canAccess(): bool
    {
        return Setting::isAiEnabled() && parent::canAccess();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('input_type')
                    ->label('Mode')
                    ->badge()
                    ->formatStateUsing(fn (AiIngestionInputType $state): string => $state->label()),
                TextColumn::make('scam_risk_score')->label('Skor Risiko'),
                TextColumn::make('scam_risk_level')
                    ->label('Level Risiko')
                    ->badge()
                    ->formatStateUsing(fn (?ScamRiskLevel $state): string => $state?->label() ?? '-')
                    ->color(fn (?ScamRiskLevel $state): string => $state?->color() ?? 'gray'),
                TextColumn::make('processing_status')->label('Status'),
                TextColumn::make('createdJob.title')->label('Lowongan Dibuat')->placeholder('-'),
                TextColumn::make('created_at')->label('Waktu')->dateTime('d M Y H:i'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAiIngestions::route('/'),
        ];
    }
}
