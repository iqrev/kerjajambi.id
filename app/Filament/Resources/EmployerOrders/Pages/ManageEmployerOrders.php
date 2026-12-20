<?php

namespace App\Filament\Resources\EmployerOrders\Pages;

use App\Filament\Resources\EmployerOrders\EmployerOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageEmployerOrders extends ManageRecords
{
    protected static string $resource = EmployerOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
