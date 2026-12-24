<?php

namespace App\Filament\Resources\Suppliers\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Tabel supplier toko.
 *
 * Info utama nama dan kontak supplier. Alamat ditaruh
 * kecil di bawah nama supaya tabel tetap ringkas di
 * layar kecil.
 */
class SuppliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Supplier')
                    ->description(fn ($record): ?string => $record->alamat)
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('kontak')
                    ->label('Kontak')
                    ->placeholder('Belum ada kontak')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('pembelian_count')
                    ->label('Pembelian')
                    ->counts('pembelian')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state . ' kali')
                    ->sortable(),
            ])
            ->defaultSort('nama')
            ->stackedOnMobile()
            ->recordActions([
                EditAction::make(),
            ]);
    }
}