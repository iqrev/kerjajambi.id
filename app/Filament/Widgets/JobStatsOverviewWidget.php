<?php

namespace App\Filament\Widgets;

use App\Enums\JobReportStatus;
use App\Enums\JobStatus;
use App\Enums\UserRole;
use App\Filament\Resources\JobReports\JobReportResource;
use App\Filament\Resources\Jobs\JobResource;
use App\Models\Job;
use App\Models\JobReport;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class JobStatsOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    protected function getStats(): array
    {
        $activeCount = Job::query()->active()->count();
        $pendingCount = Job::query()->where('status', JobStatus::PendingReview)->count();
        $openReports = JobReport::query()->where('status', JobReportStatus::Open)->count();
        $views = (int) Job::query()->active()->sum('views_count');
        $clicks = (int) Job::query()->active()->sum('apply_clicks');

        return [
            Stat::make('Lowongan Aktif', number_format($activeCount, 0, ',', '.'))
                ->description('Sedang tayang di situs publik')
                ->color('success')
                ->icon(Heroicon::OutlinedBriefcase)
                ->url(JobResource::getUrl('index')),
            Stat::make('Menunggu Moderasi', number_format($pendingCount, 0, ',', '.'))
                ->description('Perlu ditinjau sebelum tayang')
                ->color($pendingCount > 0 ? 'warning' : 'gray')
                ->icon(Heroicon::OutlinedClock)
                ->url(JobResource::getUrl('index')),
            Stat::make('Laporan Terbuka', number_format($openReports, 0, ',', '.'))
                ->description('Laporan pelamar perlu dicek')
                ->color($openReports > 0 ? 'danger' : 'gray')
                ->icon(Heroicon::OutlinedFlag)
                ->url(JobReportResource::getUrl('index')),
            Stat::make('Tayangan & Klik Lamar', number_format($views, 0, ',', '.').' / '.number_format($clicks, 0, ',', '.'))
                ->description('Total views / klik lamar aktif')
                ->color('info')
                ->icon(Heroicon::OutlinedCursorArrowRays),
        ];
    }
}
