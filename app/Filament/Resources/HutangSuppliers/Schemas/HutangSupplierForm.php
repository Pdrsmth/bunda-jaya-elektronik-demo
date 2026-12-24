<?php

namespace App\Filament\Resources\HutangSuppliers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HutangSupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pembelian_id')
                    ->relationship('pembelian', 'id')
                    ->required(),
                Select::make('supplier_id')
                    ->relationship('supplier', 'id')
                    ->required(),
                TextInput::make('total_hutang')
                    ->required()
                    ->numeric(),
                TextInput::make('sudah_dibayar')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('sisa_hutang')
                    ->required()
                    ->numeric(),
                DatePicker::make('jatuh_tempo')
                    ->required(),
                Select::make('status')
                    ->options(['Belum Lunas' => 'Belum lunas', 'Lunas' => 'Lunas'])
                    ->default('Belum Lunas')
                    ->required(),
            ]);
    }
}
