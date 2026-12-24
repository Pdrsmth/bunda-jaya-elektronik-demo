<?php

namespace App\Filament\Resources\PiutangPelanggans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PiutangPelangganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('transaksi_id')
                    ->relationship('transaksi', 'id')
                    ->required(),
                TextInput::make('pelanggan_nama')
                    ->required(),
                TextInput::make('pelanggan_kontak')
                    ->required(),
                TextInput::make('total_piutang')
                    ->required()
                    ->numeric(),
                TextInput::make('uang_muka')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('sudah_dibayar')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('sisa_piutang')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['Belum Lunas' => 'Belum lunas', 'Lunas' => 'Lunas'])
                    ->default('Belum Lunas')
                    ->required(),
            ]);
    }
}
