<?php

namespace App\Filament\Resources\CvGenerations;

use App\Enums\CvInputMode;
use App\Enums\CvProcessingStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Filament\Resources\CvGenerations\Pages\ManageCvGenerations;
use App\Models\CvGeneration;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Audit\AuditLogService;
use App\Services\Payment\PaymentFulfillmentService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class CvGenerationResource extends Resource
{
    protected static ?string $model = CvGeneration::class;

    protected static string|UnitEnum|null $navigationGroup = 'Bisnis & Sponsor';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Pesanan CV ATS';

    protected static ?string $modelLabel = 'Pesanan CV ATS';

    protected static ?string $pluralModelLabel = 'Pesanan CV ATS';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    public static function shouldRegisterNavigation(): bool
    {
        return Setting::isCvEnabled();
    }

    public static function canAccess(): bool
    {
        return Setting::isCvEnabled() && parent::canAccess();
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
                TextColumn::make('tracking_code')
                    ->label('Kode Tracking')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('job.title')
                    ->label('Lowongan Sasaran')
                    ->placeholder('Umum')
                    ->limit(35),
                TextColumn::make('input_mode')
                    ->label('Mode Input')
                    ->badge()
                    ->formatStateUsing(fn (CvInputMode $state): string => $state->label()),
                TextColumn::make('amount')
                    ->label('Tarif')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (PaymentStatus $state): string => $state->label())
                    ->color(fn (PaymentStatus $state): string => $state->color()),
                TextColumn::make('processing_status')
                    ->label('Pemrosesan AI')
                    ->badge()
                    ->formatStateUsing(fn (CvProcessingStatus $state): string => $state->label())
                    ->color(fn (CvProcessingStatus $state): string => $state->color()),
                TextColumn::make('ai_provider')
                    ->label('Provider')
                    ->placeholder('-'),
                TextColumn::make('data_expires_at')
                    ->label('Hapus Otomatis')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Menunggu proses'),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Pembayaran')
                    ->options(collect(PaymentStatus::cases())->mapWithKeys(fn (PaymentStatus $s) => [$s->value => $s->label()])),
                SelectFilter::make('processing_status')
                    ->label('Status Proses')
                    ->options(collect(CvProcessingStatus::cases())->mapWithKeys(fn (CvProcessingStatus $s) => [$s->value => $s->label()])),
            ])
            ->recordActions([
                Action::make('mark_paid_and_process')
                    ->label('Tandai Lunas & Proses AI')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (CvGeneration $record): bool => $record->payment_status === PaymentStatus::Pending && (auth()->user()?->isAdmin() ?? false))
                    ->action(function (CvGeneration $record, PaymentFulfillmentService $fulfillment, AuditLogService $audit): void {
                        DB::transaction(function () use ($record, $fulfillment, $audit): void {
                            $payment = Payment::query()
                                ->where('order_type', OrderType::CvGeneration->value)
                                ->where('order_id', $record->id)
                                ->lockForUpdate()
                                ->first();

                            if (! $payment) {
                                return;
                            }

                            $old = $payment->only(['status', 'paid_at']);
                            $payment->status = PaymentStatus::Paid;
                            $payment->paid_at = $payment->paid_at ?? now();
                            $payment->save();

                            $fulfillment->fulfill($payment);

                            $audit->record(
                                action: 'cv_generation.marked_paid_manual',
                                model: $record,
                                oldValues: $old,
                                newValues: ['payment_status' => PaymentStatus::Paid->value],
                                actor: auth()->user(),
                            );
                        });

                        Notification::make()
                            ->title('Pembayaran diverifikasi dan CV masuk antrean proses')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCvGenerations::route('/'),
        ];
    }
}
