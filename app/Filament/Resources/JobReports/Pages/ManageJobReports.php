<?php

namespace App\Filament\Resources\JobReports\Pages;

use App\Filament\Resources\JobReports\JobReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageJobReports extends ManageRecords
{
    protected static string $resource = JobReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
