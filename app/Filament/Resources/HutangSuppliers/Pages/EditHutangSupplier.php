<?php

namespace App\Filament\Resources\HutangSuppliers\Pages;

use App\Filament\Resources\HutangSuppliers\HutangSupplierResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHutangSupplier extends EditRecord
{
    protected static string $resource = HutangSupplierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
