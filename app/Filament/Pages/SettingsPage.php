<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\Audit\AuditLogService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class SettingsPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Sistem & Pengaturan';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Sistem & SEO';

    protected static ?string $title = 'Pengaturan Sistem & SEO';

    protected static ?string $slug = 'settings';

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
            'ai_enabled' => Setting::isAiEnabled(),
            'cv_enabled' => Setting::isCvEnabled(),
            'maintenance_mode' => Setting::isMaintenanceEnabled(),
            'ad_slot_homepage_enabled' => Setting::isAdSlotEnabled('homepage'),
            'ad_slot_job_listing_top_enabled' => Setting::isAdSlotEnabled('job_listing_top'),
            'ad_slot_job_listing_in_feed_enabled' => Setting::isAdSlotEnabled('job_listing_in_feed'),
            'ad_slot_job_listing_enabled' => Setting::isAdSlotEnabled('job_listing'),
            'ad_slot_job_detail_enabled' => Setting::isAdSlotEnabled('job_detail'),
            'ad_slot_article_detail_enabled' => Setting::isAdSlotEnabled('article_detail'),
            'ad_slot_left_rail_enabled' => Setting::isAdSlotEnabled('left_rail'),
            'ad_slot_right_rail_enabled' => Setting::isAdSlotEnabled('right_rail'),
            'seo_site_title' => (string) Setting::getValue('seo_site_title', 'KerjaJambi | Lowongan Kerja Provinsi Jambi Terbaru & Terpercaya'),
            'seo_meta_description' => (string) Setting::getValue('seo_meta_description', ''),
            'contact_email' => (string) Setting::getValue('contact_email', 'halo@kerjajambi.id'),
            'contact_whatsapp' => (string) Setting::getValue('contact_whatsapp', '6281270001234'),
            'contact_address' => (string) Setting::getValue('contact_address', 'Kota Jambi, Provinsi Jambi'),
            'ecosystem_websitejambi_url' => (string) Setting::getValue('ecosystem_websitejambi_url', config('kerjajambi.ecosystem.websitejambi_url')),
            'ecosystem_websitejambi_whatsapp' => (string) Setting::getValue('ecosystem_websitejambi_whatsapp', ''),
            'ecosystem_promo_enabled' => filter_var(Setting::getValue('ecosystem_promo_enabled', true), FILTER_VALIDATE_BOOLEAN),
            'ecosystem_manokos_url' => (string) Setting::getValue('ecosystem_manokos_url', config('kerjajambi.ecosystem.manokos_url')),
            'cv_price' => (int) Setting::getValue('cv_price', config('kerjajambi.cv.price', 15000)),
            'cv_download_expiry' => (int) Setting::getValue('cv_download_expiry', config('kerjajambi.cv.download_expiry_hours', 24)),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kontrol Fitur AI & CV')
                    ->columns(2)
                    ->schema([
                        Toggle::make('ai_enabled')
                            ->label('Aktifkan Fitur AI')
                            ->helperText('Mengaktifkan AI Smart Ingest di admin dan Generator Pesan Lamaran di halaman detail loker.'),
                        Toggle::make('cv_enabled')
                            ->label('Aktifkan Fitur Cek CV ATS (/cek-cv)')
                            ->helperText('Mengaktifkan halaman penyesuaian CV ATS untuk pelamar.'),
                    ]),
                Section::make('Mode Maintenance')
                    ->description('Pengunjung melihat halaman pemeliharaan saat mode ini aktif. Panel admin tetap dapat digunakan.')
                    ->schema([
                        Toggle::make('maintenance_mode')
                            ->label('Aktifkan Mode Maintenance'),
                    ]),
                Section::make('Kontrol Space Iklan (On / Off per Posisi)')
                    ->description('Matikan toggle jika tidak ingin menampilkan iklan maupun thumbnail placeholder di posisi tersebut.')
                    ->columns(2)
                    ->schema([
                        Toggle::make('ad_slot_homepage_enabled')
                            ->label('Beranda Bawah (1600 x 200 px)'),
                        Toggle::make('ad_slot_job_listing_top_enabled')
                            ->label('Daftar Loker Atas (728 x 90 px)'),
                        Toggle::make('ad_slot_job_listing_in_feed_enabled')
                            ->label('Tengah Daftar Loker / In-Feed (728 x 120 px)'),
                        Toggle::make('ad_slot_job_listing_enabled')
                            ->label('Sidebar Daftar Loker (300 x 250 px)'),
                        Toggle::make('ad_slot_job_detail_enabled')
                            ->label('Sidebar Detail Loker (300 x 250 px)'),
                        Toggle::make('ad_slot_article_detail_enabled')
                            ->label('Halaman Blog & Artikel (728 x 90 px)'),
                        Toggle::make('ad_slot_left_rail_enabled')
                            ->label('Rail Iklan Kiri, desktop (160 x 600 px)'),
                        Toggle::make('ad_slot_right_rail_enabled')
                            ->label('Rail Iklan Kanan, desktop (160 x 600 px)'),
                    ]),
                Section::make('SEO Beranda & Direktori')
                    ->schema([
                        TextInput::make('seo_site_title')
                            ->label('Judul Situs Utama (SEO Title)')
                            ->required()
                            ->maxLength(160),
                        Textarea::make('seo_meta_description')
                            ->label('Deskripsi Meta Beranda')
                            ->required()
                            ->rows(3)
                            ->maxLength(300),
                    ]),
                Section::make('Kontak Resmi KerjaJambi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_email')
                            ->label('Email Resmi')
                            ->email()
                            ->required()
                            ->maxLength(150),
                        TextInput::make('contact_whatsapp')
                            ->label('Nomor WhatsApp Resmi')
                            ->required()
                            ->maxLength(30),
                        TextInput::make('contact_address')
                            ->label('Alamat Operasional')
                            ->required()
                            ->maxLength(200)
                            ->columnSpanFull(),
                    ]),
                Section::make('Tautan Ekosistem & Layanan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('ecosystem_websitejambi_url')
                            ->label('URL WebsiteJambi')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('ecosystem_websitejambi_whatsapp')
                            ->label('WhatsApp Konsultasi WebsiteJambi')
                            ->helperText('Kosongkan untuk memakai Nomor WhatsApp Resmi KerjaJambi.')
                            ->maxLength(30),
                        Toggle::make('ecosystem_promo_enabled')
                            ->label('Aktifkan Promosi WebsiteJambi Internal')
                            ->helperText('Menampilkan blok penawaran pembuatan website pada alur employer, invoice PDF, dan halaman Tentang Kami.'),
                        TextInput::make('ecosystem_manokos_url')
                            ->label('URL ManoKos')
                            ->url()
                            ->maxLength(255),
                        TextInput::make('cv_price')
                            ->label('Tarif Layanan CV ATS (IDR)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('cv_download_expiry')
                            ->label('Masa Retensi File CV (Jam)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(72)
                            ->required(),
                    ]),
            ])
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
                                ->label('Simpan Pengaturan')
                                ->submit('save'),
                        ]),
                    ]),
            ]);
    }

    public function save(AuditLogService $audit): void
    {
        $state = $this->form->getState();

        $schemaMap = [
            'ai_enabled' => ['features', 'boolean'],
            'cv_enabled' => ['features', 'boolean'],
            'maintenance_mode' => ['system', 'boolean'],
            'ad_slot_homepage_enabled' => ['ads', 'boolean'],
            'ad_slot_job_listing_top_enabled' => ['ads', 'boolean'],
            'ad_slot_job_listing_in_feed_enabled' => ['ads', 'boolean'],
            'ad_slot_job_listing_enabled' => ['ads', 'boolean'],
            'ad_slot_job_detail_enabled' => ['ads', 'boolean'],
            'ad_slot_article_detail_enabled' => ['ads', 'boolean'],
            'ad_slot_left_rail_enabled' => ['ads', 'boolean'],
            'ad_slot_right_rail_enabled' => ['ads', 'boolean'],
            'seo_site_title' => ['seo', 'string'],
            'seo_meta_description' => ['seo', 'string'],
            'contact_email' => ['contact', 'string'],
            'contact_whatsapp' => ['contact', 'string'],
            'contact_address' => ['contact', 'string'],
            'ecosystem_websitejambi_url' => ['ecosystem', 'string'],
            'ecosystem_websitejambi_whatsapp' => ['ecosystem', 'string'],
            'ecosystem_promo_enabled' => ['ecosystem', 'boolean'],
            'ecosystem_manokos_url' => ['ecosystem', 'string'],
            'cv_price' => ['pricing', 'integer'],
            'cv_download_expiry' => ['pricing', 'integer'],
        ];

        $oldValues = [];
        $newValues = [];
        $lastSetting = null;

        foreach ($schemaMap as $key => [$group, $type]) {
            $oldValues[$key] = Setting::getValue($key);
            $newValues[$key] = $state[$key] ?? '';
            $lastSetting = Setting::setValue($key, $newValues[$key], $group, $type);
        }

        Cache::forget('sitemap_xml');

        if ($lastSetting !== null) {
            $audit->record(
                action: 'settings.updated',
                model: $lastSetting,
                oldValues: $oldValues,
                newValues: $newValues,
                actor: auth()->user(),
            );
        }

        Notification::make()
            ->title('Pengaturan sistem dan SEO berhasil disimpan')
            ->success()
            ->send();
    }
}
