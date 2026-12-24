<?php

namespace App\Filament\Resources\PiutangPelanggans\Pages;

use App\Filament\Resources\PiutangPelanggans\PiutangPelangganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPiutangPelanggans extends ListRecords
{
    protected static string $resource = PiutangPelangganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
