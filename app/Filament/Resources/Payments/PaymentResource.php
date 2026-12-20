<?php

namespace App\Filament\Resources\Payments;

use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Payments\Pages\ManagePayments;
use App\Models\Payment;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|UnitEnum|null $navigationGroup = 'Bisnis & Sponsor';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pembayaran';

    protected static ?string $modelLabel = 'Pembayaran';

    protected static ?string $pluralModelLabel = 'Pembayaran';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('gateway_reference')->label('Referensi Gateway')->disabled(),
                TextInput::make('payment_method')->label('Metode')->disabled(),
                TextInput::make('amount')->label('Nominal')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('gateway_reference')->label('Referensi')->searchable(),
                TextColumn::make('gateway')
                    ->label('Gateway')
                    ->formatStateUsing(fn (PaymentGateway $state): string => $state->label()),
                TextColumn::make('order_type')
                    ->label('Jenis Order')
                    ->formatStateUsing(fn (OrderType $state): string => $state->label()),
                TextColumn::make('payment_method')->label('Metode')->placeholder('-'),
                TextColumn::make('amount')->label('Nominal')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (PaymentStatus $state): string => $state->label())
                    ->color(fn (PaymentStatus $state): string => $state->color()),
                TextColumn::make('paid_at')->label('Dibayar')->dateTime('d M Y H:i')->placeholder('-'),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePayments::route('/'),
        ];
    }
}
