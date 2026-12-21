<?php

namespace App\Filament\Pages;

use App\Enums\SponsorPlacement;
use App\Enums\SponsorStatus;
use App\Models\Sponsor;
use App\Services\Audit\AuditLogService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class HomeSponsorRailsPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Bisnis & Sponsor';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $navigationLabel = 'Rail Iklan Beranda';

    protected static ?string $title = 'Rail Iklan Beranda';

    protected static ?string $slug = 'homepage-sponsor-rails';

    protected string $view = 'filament.pages.home-sponsor-rails-page';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill([
            ...$this->panelState('left', SponsorPlacement::LeftRail),
            ...$this->panelState('right', SponsorPlacement::RightRail),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Panel Kiri')
                    ->description('Mengatur sponsor yang tampil di sisi kiri Beranda.')
                    ->schema($this->panelFields('left')),
                Section::make('Panel Kanan')
                    ->description('Mengatur sponsor yang tampil di sisi kanan Beranda.')
                    ->schema($this->panelFields('right')),
            ])
            ->columns(2)
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan Panel Iklan')
                                ->submit('save'),
                        ]),
                    ]),
            ]);
    }

    public function save(AuditLogService $audit): void
    {
        $state = $this->form->getState();

        DB::transaction(function () use ($state, $audit): void {
            $this->savePanel('left', SponsorPlacement::LeftRail, $state, $audit);
            $this->savePanel('right', SponsorPlacement::RightRail, $state, $audit);
        });

        Notification::make()
            ->title('Panel iklan kiri dan kanan berhasil disimpan')
            ->success()
            ->send();
    }

    /**
     * @return array<int, Component>
     */
    private function panelFields(string $prefix): array
    {
        $statusField = "{$prefix}_status";

        return [
            Select::make($statusField)
                ->label('Status Penayangan')
                ->options(collect(SponsorStatus::cases())->mapWithKeys(fn (SponsorStatus $status): array => [$status->value => $status->label()]))
                ->default(SponsorStatus::Paused->value)
                ->required(),
            TextInput::make("{$prefix}_name")
                ->label('Nama Sponsor')
                ->required(fn (Get $get): bool => $get($statusField) === SponsorStatus::Active->value)
                ->maxLength(160),
            Textarea::make("{$prefix}_description")
                ->label('Informasi Sponsor')
                ->rows(3)
                ->maxLength(1000)
                ->columnSpanFull(),
            FileUpload::make("{$prefix}_logo")
                ->label('Logo')
                ->disk('public')
                ->directory('sponsors')
                ->image()
                ->maxSize(2048),
            FileUpload::make("{$prefix}_banner")
                ->label('Banner')
                ->disk('public')
                ->directory('sponsors')
                ->image()
                ->maxSize(2048),
            TextInput::make("{$prefix}_destination_url")
                ->label('URL Tujuan')
                ->url()
                ->required(fn (Get $get): bool => $get($statusField) === SponsorStatus::Active->value)
                ->maxLength(255),
            TextInput::make("{$prefix}_price")
                ->label('Nilai Sponsor (IDR)')
                ->numeric()
                ->minValue(0)
                ->prefix('Rp')
                ->default(0)
                ->required(),
            DateTimePicker::make("{$prefix}_start_at")
                ->label('Mulai Tayang')
                ->required(fn (Get $get): bool => $get($statusField) === SponsorStatus::Active->value),
            DateTimePicker::make("{$prefix}_end_at")
                ->label('Selesai Tayang')
                ->required(fn (Get $get): bool => $get($statusField) === SponsorStatus::Active->value),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function panelState(string $prefix, SponsorPlacement $placement): array
    {
        $sponsor = $this->sponsorForPlacement($placement);

        return [
            "{$prefix}_status" => $sponsor?->status->value ?? SponsorStatus::Paused->value,
            "{$prefix}_name" => $sponsor?->name ?? '',
            "{$prefix}_description" => $sponsor?->description ?? '',
            "{$prefix}_logo" => $sponsor?->logo,
            "{$prefix}_banner" => $sponsor?->banner,
            "{$prefix}_destination_url" => $sponsor?->destination_url ?? '',
            "{$prefix}_price" => $sponsor?->price ?? 0,
            "{$prefix}_start_at" => $sponsor?->start_at ?? now(),
            "{$prefix}_end_at" => $sponsor?->end_at ?? now()->addMonth(),
        ];
    }

    /**
     * @param  array<string, mixed>  $state
     */
    private function savePanel(string $prefix, SponsorPlacement $placement, array $state, AuditLogService $audit): void
    {
        $sponsor = $this->sponsorForPlacement($placement);
        $status = SponsorStatus::tryFrom((string) ($state["{$prefix}_status"] ?? '')) ?? SponsorStatus::Paused;
        $name = trim((string) ($state["{$prefix}_name"] ?? ''));

        if ($sponsor === null && $status !== SponsorStatus::Active && $name === '') {
            return;
        }

        if ($name === '' && $sponsor !== null) {
            $name = $sponsor->name;
        }

        if ($name === '') {
            return;
        }

        $oldValues = $sponsor?->only([
            'name', 'description', 'logo', 'banner', 'destination_url', 'start_at', 'end_at', 'price', 'status',
        ]) ?? [];

        $values = [
            'name' => $name,
            'description' => $state["{$prefix}_description"] ?? null,
            'logo' => $state["{$prefix}_logo"] ?? null,
            'banner' => $state["{$prefix}_banner"] ?? null,
            'destination_url' => $state["{$prefix}_destination_url"] ?? $sponsor?->destination_url ?? '',
            'placement' => $placement,
            'start_at' => $state["{$prefix}_start_at"] ?? $sponsor?->start_at ?? now(),
            'end_at' => $state["{$prefix}_end_at"] ?? $sponsor?->end_at ?? now()->addMonth(),
            'price' => (int) ($state["{$prefix}_price"] ?? 0),
            'status' => $status,
        ];

        if ($sponsor === null) {
            $sponsor = Sponsor::query()->create($values);
            $action = 'sponsor.rail_created';
        } else {
            $sponsor->update($values);
            $action = 'sponsor.rail_updated';
        }

        $audit->record(
            action: $action,
            model: $sponsor,
            oldValues: $oldValues,
            newValues: $sponsor->only([
                'name', 'description', 'logo', 'banner', 'destination_url', 'placement', 'start_at', 'end_at', 'price', 'status',
            ]),
            actor: auth()->user(),
        );
    }

    private function sponsorForPlacement(SponsorPlacement $placement): ?Sponsor
    {
        return Sponsor::query()->activeForPlacement($placement)->first()
            ?? Sponsor::query()
                ->where('placement', $placement)
                ->orderByDesc('start_at')
                ->first();
    }
}
