<?php

namespace App\Filament\Resources\Mereks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MerekForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
            ]);
    }
}
