<?php

namespace App\Filament\Resources\PiutangPelanggans\Pages;

use App\Filament\Resources\PiutangPelanggans\PiutangPelangganResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPiutangPelanggan extends EditRecord
{
    protected static string $resource = PiutangPelangganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
