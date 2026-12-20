<?php

namespace App\Filament\Widgets;

use App\Enums\JobStatus;
use App\Enums\UserRole;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\ChartWidget;

class JobsByCityChartWidget extends ChartWidget
{
    protected ?string $heading = 'Distribusi Loker Aktif per Wilayah';

    protected ?string $description = 'Sebaran lowongan aktif di kabupaten dan kota Provinsi Jambi.';

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    protected function getData(): array
    {
        $rows = DB::table('jobs')
            ->join('districts', 'districts.id', '=', 'jobs.district_id')
            ->whereNull('jobs.deleted_at')
            ->where('jobs.status', JobStatus::Published->value)
            ->where(function ($query): void {
                $query->whereNull('jobs.expires_at')->orWhere('jobs.expires_at', '>', now());
            })
            ->selectRaw('districts.city as city, COUNT(jobs.id) as total')
            ->groupBy('districts.city')
            ->orderByDesc('total')
            ->get();

        if ($rows->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'Lowongan Aktif',
                        'data' => [0],
                        'backgroundColor' => '#CBD5E1',
                        'borderRadius' => 6,
                    ],
                ],
                'labels' => ['Belum ada data'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Lowongan Aktif',
                    'data' => $rows->pluck('total')->map(fn ($v): int => (int) $v)->all(),
                    'backgroundColor' => '#0EA5E9',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $rows->pluck('city')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
