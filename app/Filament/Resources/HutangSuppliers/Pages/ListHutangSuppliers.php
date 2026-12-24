<?php

namespace App\Filament\Resources\HutangSuppliers\Pages;

use App\Filament\Resources\HutangSuppliers\HutangSupplierResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHutangSuppliers extends ListRecords
{
    protected static string $resource = HutangSupplierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
