<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Models\JobCategory;
use Filament\Widgets\ChartWidget;

class JobsByCategoryChartWidget extends ChartWidget
{
    protected ?string $heading = 'Distribusi Loker Aktif per Bidang';

    protected ?string $description = 'Jumlah lowongan aktif berdasarkan kategori pekerjaan.';

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->is_active && in_array($user->role, [UserRole::Admin, UserRole::Moderator], true));
    }

    protected function getData(): array
    {
        $categories = JobCategory::query()
            ->active()
            ->withCount(['jobs' => fn ($query) => $query->active()])
            ->orderByDesc('jobs_count')
            ->limit(10)
            ->get();

        if ($categories->isEmpty()) {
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
                    'data' => $categories->pluck('jobs_count')->all(),
                    'backgroundColor' => '#2563EB',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $categories->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
