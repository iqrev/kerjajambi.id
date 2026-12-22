<?php

namespace App\Filament\Resources\Jobs;

use App\Enums\ApplyMethod;
use App\Enums\CompanyVerificationStatus;
use App\Enums\EducationLevel;
use App\Enums\JobSourceType;
use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\WorkSystem;
use App\Filament\Resources\Jobs\Pages\ManageJobs;
use App\Models\Company;
use App\Models\District;
use App\Models\Job;
use App\Services\Job\JobPublishingService;
use App\Services\Job\PromoExportService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

class JobResource extends Resource
{
    protected static ?string $model = Job::class;

    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Lowongan Kerja';

    protected static ?string $modelLabel = 'Lowongan';

    protected static ?string $pluralModelLabel = 'Lowongan Kerja';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    public static function getNavigationBadge(): ?string
    {
        $count = Job::query()->where('status', JobStatus::PendingReview)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Detail Lowongan')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Posisi & Lokasi')
                            ->schema([
                Section::make('Informasi Utama')
                    ->columns(2)
                    ->schema([
                        Select::make('company_id')
                            ->label('Perusahaan')
                            ->relationship('company', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Perusahaan / Usaha')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('district_id')
                                    ->label('Kecamatan')
                                    ->relationship('district', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('phone')
                                    ->label('WhatsApp / Telepon')
                                    ->maxLength(50),
                                TextInput::make('email')
                                    ->label('Email Perusahaan')
                                    ->email()
                                    ->maxLength(150),
                                Textarea::make('address')
                                    ->label('Alamat Lengkap')
                                    ->rows(2),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $base = Str::slug((string) $data['name']) ?: 'perusahaan';
                                do {
                                    $slug = $base.'-'.Str::lower(Str::random(5));
                                } while (Company::withTrashed()->where('slug', $slug)->exists());

                                $company = Company::query()->create([
                                    'name' => trim((string) $data['name']),
                                    'slug' => $slug,
                                    'district_id' => $data['district_id'] ?? null,
                                    'phone' => $data['phone'] ?? null,
                                    'email' => $data['email'] ?? null,
                                    'address' => $data['address'] ?? null,
                                    'verification_status' => CompanyVerificationStatus::Unverified,
                                ]);

                                return $company->id;
                            }),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->preload()
                            ->required(),
                        TextInput::make('title')
                            ->label('Nama Posisi')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?Job $record): void {
                                if ($record === null && filled($state) && blank($get('slug'))) {
                                    $set('slug', Str::slug($state).'-'.Str::lower(Str::random(4)));
                                }
                            }),
                        Select::make('city_filter')
                            ->label('Kabupaten / Kota Penempatan')
                            ->options(fn (): array => District::cityOptions())
                            ->searchable()
                            ->live()
                            ->dehydrated(false)
                            ->afterStateHydrated(function (Select $component, ?Job $record): void {
                                if ($record?->district?->city_slug) {
                                    $component->state($record->district->city_slug);
                                }
                            })
                            ->afterStateUpdated(fn (Set $set) => $set('district_id', null)),
                        Select::make('district_id')
                            ->label('Kecamatan Penempatan')
                            ->options(function (Get $get): array {
                                $citySlug = $get('city_filter');

                                $query = District::query()->active()->orderBy('name');
                                if (filled($citySlug)) {
                                    $query->where('city_slug', (string) $citySlug);
                                }

                                return $query->get()
                                    ->mapWithKeys(fn (District $d): array => [
                                        $d->id => filled($citySlug) ? $d->name : "{$d->name} ({$d->city})",
                                    ])
                                    ->all();
                            })
                            ->searchable()
                            ->required(),
                        TextInput::make('village')
                            ->label('Kelurahan / Desa')
                            ->maxLength(150),
                        TextInput::make('vacancies')
                            ->label('Jumlah Kebutuhan')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required(),
                        Textarea::make('address')
                            ->label('Alamat / Patokan Lokasi Kerja')
                            ->rows(2),
                        TextInput::make('map_url')
                            ->label('Tautan Google Maps')
                            ->url()
                            ->maxLength(255),
                    ]),
                            ]),

                        Tab::make('Kualifikasi')
                            ->schema([
                Section::make('Detail & Kualifikasi')
                    ->columns(2)
                    ->schema([
                        Select::make('education')
                            ->label('Pendidikan Minimal')
                            ->options(collect(EducationLevel::cases())->mapWithKeys(fn (EducationLevel $e) => [$e->value => $e->label()]))
                            ->default(EducationLevel::SmaSmk->value),
                        Select::make('job_type')
                            ->label('Tipe Pekerjaan')
                            ->options(collect(JobType::cases())->mapWithKeys(fn (JobType $t) => [$t->value => $t->label()]))
                            ->default(JobType::FullTime->value)
                            ->required(),
                        Select::make('work_system')
                            ->label('Sistem Kerja')
                            ->options(collect(WorkSystem::cases())->mapWithKeys(fn (WorkSystem $w) => [$w->value => $w->label()]))
                            ->default(WorkSystem::Onsite->value)
                            ->required(),
                        TextInput::make('working_hours')
                            ->label('Jam Kerja / Shift')
                            ->maxLength(150),
                        Textarea::make('description')
                            ->label('Deskripsi Pekerjaan')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('responsibilities')
                            ->label('Tanggung Jawab')
                            ->rows(3),
                        Textarea::make('requirements')
                            ->label('Kualifikasi')
                            ->rows(4)
                            ->placeholder("Satu kualifikasi per baris\nContoh: Minimal pendidikan S1\nPengalaman kerja 2 tahun")
                            ->helperText('Tulis satu syarat per baris. Setiap baris akan tampil sebagai poin.'),
                    ]),
                            ]),

                        Tab::make('Gaji & Lamaran')
                            ->schema([
                Section::make('Gaji & Kanal Lamaran')
                    ->columns(2)
                    ->schema([
                        Toggle::make('salary_disclosed')
                            ->label('Tampilkan Gaji')
                            ->live()
                            ->columnSpanFull(),
                        TextInput::make('salary_min')
                            ->label('Gaji Minimum (Rp)')
                            ->numeric()
                            ->visible(fn (Get $get): bool => (bool) $get('salary_disclosed')),
                        TextInput::make('salary_max')
                            ->label('Gaji Maksimum (Rp)')
                            ->numeric()
                            ->visible(fn (Get $get): bool => (bool) $get('salary_disclosed')),
                        Select::make('apply_method')
                            ->label('Metode Lamaran')
                            ->options(collect(ApplyMethod::cases())->mapWithKeys(fn (ApplyMethod $a) => [$a->value => $a->label()]))
                            ->default(ApplyMethod::Whatsapp->value)
                            ->live()
                            ->required(),
                        TextInput::make('apply_contact')
                            ->label('Kontak Lamaran (WA/Email)')
                            ->maxLength(255)
                            ->visible(fn (Get $get): bool => $get('apply_method') !== ApplyMethod::ExternalUrl->value),
                        TextInput::make('apply_url')
                            ->label('URL Lamaran')
                            ->url()
                            ->maxLength(255)
                            ->visible(fn (Get $get): bool => $get('apply_method') === ApplyMethod::ExternalUrl->value),
                        Textarea::make('apply_instructions')
                            ->label('Instruksi Lamaran')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                            ]),

                        Tab::make('Publikasi')
                            ->schema([
                Section::make('Status, Sumber & Penayangan')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(JobStatus::cases())->mapWithKeys(fn (JobStatus $s) => [$s->value => $s->label()]))
                            ->default(JobStatus::PendingReview->value)
                            ->required(),
                        Select::make('source_type')
                            ->label('Sumber Lowongan')
                            ->options(collect(JobSourceType::cases())->mapWithKeys(fn (JobSourceType $s) => [$s->value => $s->label()]))
                            ->default(JobSourceType::Manual->value)
                            ->required(),
                        TextInput::make('source_url')
                            ->label('URL Sumber Asli')
                            ->url()
                            ->maxLength(255),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi'),
                        DateTimePicker::make('expires_at')
                            ->label('Batas Lamaran')
                            ->default(fn () => now()->addDays(30)),
                        Toggle::make('is_verified')
                            ->label('Terverifikasi'),
                        Toggle::make('is_featured')
                            ->label('Unggulan (Featured)'),
                        Toggle::make('is_urgent')
                            ->label('Segera (Urgent)'),
                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Posisi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company.name')
                    ->label('Perusahaan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('district.name')
                    ->label('Kecamatan')
                    ->sortable(),
                TextColumn::make('district.city')
                    ->label('Kab. / Kota')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (JobStatus $state): string => $state->label())
                    ->color(fn (JobStatus $state): string => $state->color()),
                IconColumn::make('is_verified')
                    ->label('Verified')
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                IconColumn::make('is_urgent')
                    ->label('Urgent')
                    ->boolean(),
                TextColumn::make('expires_at')
                    ->label('Berakhir')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(JobStatus::cases())->mapWithKeys(fn (JobStatus $s) => [$s->value => $s->label()])),
                SelectFilter::make('city')
                    ->label('Kabupaten / Kota')
                    ->options(fn (): array => District::cityOptions())
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }

                        return $query->whereHas('district', fn (Builder $q) => $q->where('city_slug', $data['value']));
                    }),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('approve_publish')
                    ->label('Approve & Publish')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Job $record): bool => $record->status !== JobStatus::Published)
                    ->action(fn (Job $record, JobPublishingService $service) => $service->approveAndPublish($record, auth()->user())),
                Action::make('edit_publish')
                    ->label('Edit & Publish')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('primary')
                    ->fillForm(fn (Job $record): array => [
                        'title' => $record->title,
                        'description' => $record->description,
                        'apply_contact' => $record->apply_contact,
                        'apply_url' => $record->apply_url,
                    ])
                    ->schema([
                        TextInput::make('title')->label('Nama Posisi')->required()->maxLength(255),
                        Textarea::make('description')->label('Deskripsi')->rows(4)->required(),
                        TextInput::make('apply_contact')->label('Kontak Lamaran')->maxLength(255),
                        TextInput::make('apply_url')->label('URL Lamaran')->url()->maxLength(255),
                    ])
                    ->action(function (Job $record, array $data, JobPublishingService $service): void {
                        $record->fill($data)->save();
                        $service->approveAndPublish($record, auth()->user());
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->minLength(5)
                            ->rows(3),
                    ])
                    ->action(fn (Job $record, array $data, JobPublishingService $service) => $service->reject($record, (string) $data['rejection_reason'], auth()->user())),
                Action::make('preview_public')
                    ->label('Lihat di Web')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Job $record): string => route('jobs.show', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Job $record): bool => $record->isPubliclyVisible()),
                ActionGroup::make([
                    Action::make('toggle_verified')
                        ->label(fn (Job $record): string => $record->is_verified ? 'Batalkan Verified' : 'Mark as Verified')
                        ->action(fn (Job $record, JobPublishingService $service) => $service->toggleVerified($record, auth()->user())),
                    Action::make('toggle_featured')
                        ->label(fn (Job $record): string => $record->is_featured ? 'Batalkan Featured' : 'Mark as Featured')
                        ->action(fn (Job $record, JobPublishingService $service) => $service->toggleFeatured($record, 30, auth()->user())),
                    Action::make('toggle_urgent')
                        ->label(fn (Job $record): string => $record->is_urgent ? 'Batalkan Urgent' : 'Mark as Urgent')
                        ->action(fn (Job $record, JobPublishingService $service) => $service->toggleUrgent($record, auth()->user())),
                    Action::make('mark_expired')
                        ->label('Mark as Expired')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->visible(fn (Job $record): bool => $record->status !== JobStatus::Expired)
                        ->action(fn (Job $record, JobPublishingService $service) => $service->markExpired($record, auth()->user())),
                    Action::make('copy_promo_wa')
                        ->label('Format Promo WhatsApp')
                        ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                        ->visible(fn (Job $record): bool => $record->isPubliclyVisible() && ! $record->isCurrentlyExpired())
                        ->fillForm(fn (Job $record, PromoExportService $promo): array => [
                            'promo_text' => $promo->formatWhatsApp($record),
                        ])
                        ->schema([
                            Textarea::make('promo_text')
                                ->label('Salin Teks WhatsApp')
                                ->rows(11)
                                ->readOnly(),
                        ])
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup'),
                    Action::make('copy_promo_ig')
                        ->label('Format Caption Instagram')
                        ->icon(Heroicon::OutlinedMegaphone)
                        ->visible(fn (Job $record): bool => $record->isPubliclyVisible() && ! $record->isCurrentlyExpired())
                        ->fillForm(fn (Job $record, PromoExportService $promo): array => [
                            'promo_text' => $promo->formatInstagram($record),
                        ])
                        ->schema([
                            Textarea::make('promo_text')
                                ->label('Salin Caption Instagram')
                                ->rows(12)
                                ->readOnly(),
                        ])
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup'),
                    EditAction::make(),
                    DeleteAction::make(),
                    ForceDeleteAction::make(),
                    RestoreAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve_selected')
                        ->label('Setujui dan tayangkan')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Setujui lowongan terpilih?')
                        ->modalDescription('Hanya lowongan yang masih menunggu review yang akan ditayangkan.')
                        ->action(function (EloquentCollection $records, JobPublishingService $service): void {
                            $result = $service->approvePendingMany($records, auth()->user());
                            Notification::make()
                                ->success()
                                ->title("{$result['processed']} lowongan disetujui, {$result['skipped']} dilewati.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('reject_selected')
                        ->label('Tolak lowongan terpilih')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->schema([
                            Textarea::make('rejection_reason')
                                ->label('Alasan Penolakan')
                                ->required()
                                ->minLength(5)
                                ->maxLength(1000)
                                ->rows(3),
                        ])
                        ->action(function (EloquentCollection $records, array $data, JobPublishingService $service): void {
                            $result = $service->rejectPendingMany($records, (string) $data['rejection_reason'], auth()->user());
                            Notification::make()
                                ->success()
                                ->title("{$result['processed']} lowongan ditolak, {$result['skipped']} dilewati.")
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageJobs::route('/'),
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
