<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Enums\SponsorStatus;
use App\Filament\Resources\Companies\CompanyResource;
use App\Filament\Resources\EmployerOrders\EmployerOrderResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Resources\Sponsors\SponsorResource;
use App\Models\Company;
use App\Models\EmployerOrder;
use App\Models\Payment;
use App\Models\Sponsor;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BusinessStatsOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        $monthlyRevenue = (int) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->where('paid_at', '>=', now()->startOfMonth())
            ->sum('amount');

        $pendingOrders = EmployerOrder::query()
            ->where('payment_status', PaymentStatus::Pending)
            ->count();

        $companiesCount = Company::query()->count();

        $activeSponsors = Sponsor::query()
            ->where('status', SponsorStatus::Active)
            ->where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->count();

        return [
            Stat::make('Pendapatan Bulan Ini', 'Rp'.number_format($monthlyRevenue, 0, ',', '.'))
                ->description('Pembayaran lunas bulan berjalan')
                ->color('success')
                ->icon(Heroicon::OutlinedBanknotes)
                ->url(PaymentResource::getUrl('index')),
            Stat::make('Menunggu Pembayaran', number_format($pendingOrders, 0, ',', '.'))
                ->description('Pengajuan employer belum lunas')
                ->color($pendingOrders > 0 ? 'warning' : 'gray')
                ->icon(Heroicon::OutlinedCreditCard)
                ->url(EmployerOrderResource::getUrl('index')),
            Stat::make('Perusahaan Terdata', number_format($companiesCount, 0, ',', '.'))
                ->description('Profil perusahaan dan usaha')
                ->color('info')
                ->icon(Heroicon::OutlinedBuildingOffice2)
                ->url(CompanyResource::getUrl('index')),
            Stat::make('Sponsor Aktif', number_format($activeSponsors, 0, ',', '.'))
                ->description('Slot sponsor sedang berjalan')
                ->color('info')
                ->icon(Heroicon::OutlinedMegaphone)
                ->url(SponsorResource::getUrl('index')),
        ];
    }
}
