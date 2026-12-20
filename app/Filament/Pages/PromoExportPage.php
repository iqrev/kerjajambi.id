<?php

namespace App\Filament\Pages;

use App\Models\Job;
use App\Services\Job\PromoExportService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class PromoExportPage extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Operasional Loker';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $navigationLabel = 'Ekspor Promo WA & IG';

    protected static ?string $title = 'Ekspor Teks Promosi WhatsApp & Instagram';

    protected static ?string $slug = 'promo-export';

    protected string $view = 'filament.pages.promo-export-page';

    public int $limit = 5;

    public string $channel = 'whatsapp';

    public string $compiledText = '';

    public function mount(PromoExportService $promoService): void
    {
        $this->refreshCompiledText($promoService);
    }

    public function updatedLimit(PromoExportService $promoService): void
    {
        $this->refreshCompiledText($promoService);
    }

    public function updatedChannel(PromoExportService $promoService): void
    {
        $this->refreshCompiledText($promoService);
    }

    public function refreshCompiledText(PromoExportService $promoService): void
    {
        $count = in_array($this->limit, [5, 10], true) ? $this->limit : 5;
        $channel = in_array($this->channel, ['whatsapp', 'instagram'], true) ? $this->channel : 'whatsapp';

        $jobs = Job::query()
            ->active()
            ->with(['company', 'district'])
            ->defaultListingOrder()
            ->take($count)
            ->get();

        $this->compiledText = $promoService->formatDailyDigest($jobs, $channel);
    }
}
