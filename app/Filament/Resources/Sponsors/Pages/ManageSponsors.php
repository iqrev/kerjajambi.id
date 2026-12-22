<?php

namespace App\Filament\Resources\Sponsors\Pages;

use App\Enums\SponsorStatus;
use App\Filament\Resources\Sponsors\SponsorResource;
use App\Filament\Widgets\SponsorPlacementsWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSponsors extends ManageRecords
{
    protected static string $resource = SponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateDataUsing(fn (array $data): array => [
                    ...$data,
                    'status' => SponsorStatus::Paused->value,
                ]),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [SponsorPlacementsWidget::class];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }
}
