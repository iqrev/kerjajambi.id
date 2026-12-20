<?php

namespace App\Filament\Widgets;

use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use App\Filament\Pages\ChangelogPage;
use App\Models\Article;
use App\Models\Company;
use App\Models\Job;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationalInsightsStatsWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Data Pendukung Operasional';

    protected static ?int $sort = 7;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    protected function getStats(): array
    {
        $expiringSoonCount = Job::query()
            ->active()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(7))
            ->count();

        $totalViews = (int) Job::query()->active()->sum('views_count');
        $totalClicks = (int) Job::query()->active()->sum('apply_clicks');
        $overallCtr = $totalViews > 0 ? number_format(($totalClicks / $totalViews) * 100, 1).'%' : '0%';

        $companiesTotal = Company::query()->count();
        $companiesWithLogo = Company::query()->whereNotNull('logo')->where('logo', '!=', '')->count();

        $publishedArticles = Article::query()->where('status', ArticleStatus::Published)->count();
        $articleViews = (int) Article::query()->where('status', ArticleStatus::Published)->sum('views_count');

        return [
            Stat::make('Loker Berakhir <= 7 Hari', number_format($expiringSoonCount, 0, ',', '.'))
                ->description('Perlu diperpanjang atau diganti loker baru')
                ->color($expiringSoonCount > 0 ? 'warning' : 'success')
                ->icon(Heroicon::OutlinedCalendarDays),
            Stat::make('Rasio Klik Lamar (CTR)', $overallCtr)
                ->description('Perbandingan klik lamar terhadap tayangan')
                ->color('info')
                ->icon(Heroicon::OutlinedArrowTrendingUp),
            Stat::make('Kelengkapan Logo', "{$companiesWithLogo} / {$companiesTotal}")
                ->description('Perusahaan yang sudah memiliki logo resmi')
                ->color('primary')
                ->icon(Heroicon::OutlinedPhoto),
            Stat::make('Blog & Artikel Tayang', "{$publishedArticles} artikel")
                ->description(number_format($articleViews, 0, ',', '.').' total tayangan konten SEO')
                ->color('success')
                ->icon(Heroicon::OutlinedDocumentText),
            Stat::make('Versi Website', 'v'.config('kerjajambi.app.version', '1.1.0'))
                ->description('Lihat riwayat perubahan di Changelog')
                ->color('primary')
                ->icon(Heroicon::OutlinedTag)
                ->url(ChangelogPage::getUrl()),
        ];
    }
}
