<?php

namespace App\Filament\Resources\EmployerOrders;

use App\Enums\ModerationStatus;
use App\Enums\OrderType;
use App\Enums\PaymentStatus;
use App\Filament\Resources\EmployerOrders\Pages\ManageEmployerOrders;
use App\Models\EmployerOrder;
use App\Models\Payment;
use App\Services\Audit\AuditLogService;
use App\Services\Job\JobPublishingService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use UnitEnum;

class EmployerOrderResource extends Resource
{
    protected static ?string $model = EmployerOrder::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pengajuan Employer';

    protected static ?string $modelLabel = 'Pengajuan Employer';

    protected static ?string $pluralModelLabel = 'Pengajuan Employer';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function getNavigationBadge(): ?string
    {
        $count = EmployerOrder::query()->where('moderation_status', ModerationStatus::PendingReview)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('tracking_code')->label('Kode Tracking')->disabled(),
                TextInput::make('invoice_number')->label('Nomor Invoice')->disabled(),
                Select::make('moderation_status')
                    ->label('Status Moderasi')
                    ->options(collect(ModerationStatus::cases())->mapWithKeys(fn (ModerationStatus $s) => [$s->value => $s->label()]))
                    ->required(),
                Textarea::make('admin_notes')
                    ->label('Catatan Admin')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('tracking_code')->label('Tracking')->searchable()->sortable(),
                TextColumn::make('invoice_number')->label('Invoice')->searchable(),
                TextColumn::make('company.name')->label('Perusahaan')->searchable(),
                TextColumn::make('job.title')->label('Posisi')->searchable(),
                TextColumn::make('package.name')->label('Paket'),
                TextColumn::make('total_amount')->label('Nominal')->money('IDR', locale: 'id'),
                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (PaymentStatus $state): string => $state->label())
                    ->color(fn (PaymentStatus $state): string => $state->color()),
                TextColumn::make('moderation_status')
                    ->label('Moderasi')
                    ->badge()
                    ->formatStateUsing(fn (ModerationStatus $state): string => $state->label())
                    ->color(fn (ModerationStatus $state): string => $state->color()),
            ])
            ->recordActions([
                Action::make('mark_paid_manual')
                    ->label('Tandai Lunas')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->color('info')
                    ->requiresConfirmation()
                    ->visible(fn (EmployerOrder $record): bool => $record->payment_status === PaymentStatus::Pending && (auth()->user()?->isAdmin() ?? false))
                    ->action(function (EmployerOrder $record, AuditLogService $audit): void {
                        DB::transaction(function () use ($record, $audit): void {
                            $old = $record->only(['payment_status', 'paid_at']);
                            $paidAt = now();

                            $record->payment_status = PaymentStatus::Paid;
                            $record->paid_at = $record->paid_at ?? $paidAt;
                            $record->save();

                            Payment::query()
                                ->where('order_type', OrderType::EmployerOrder->value)
                                ->where('order_id', $record->id)
                                ->update([
                                    'status' => PaymentStatus::Paid->value,
                                    'paid_at' => $paidAt,
                                    'updated_at' => now(),
                                ]);

                            $audit->record(
                                action: 'employer_order.marked_paid_manual',
                                model: $record,
                                oldValues: $old,
                                newValues: $record->only(['payment_status', 'paid_at']),
                                actor: auth()->user(),
                            );
                        });
                    }),
                Action::make('approve_order_job')
                    ->label('Approve & Publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (EmployerOrder $record): bool => $record->moderation_status !== ModerationStatus::Approved)
                    ->action(fn (EmployerOrder $record, JobPublishingService $service) => $service->approveAndPublish($record->job, auth()->user())),
                Action::make('reject_order_job')
                    ->label('Reject')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->schema([
                        Textarea::make('reason')->label('Alasan Penolakan')->required()->minLength(5),
                    ])
                    ->action(fn (EmployerOrder $record, array $data, JobPublishingService $service) => $service->reject($record->job, (string) $data['reason'], auth()->user())),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEmployerOrders::route('/'),
        ];
    }
}
