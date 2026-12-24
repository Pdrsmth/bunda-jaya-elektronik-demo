<?php

namespace App\Filament\Resources\Kategoris\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Tabel kategori toko.
 *
 * Di layar kecil info yang ditampilkan hanya nama kategori,
 * deskripsi singkat, dan jumlah barang. Tanggal dibuat dan
 * diubah tidak ditampilkan karena tidak membantu kerja toko.
 */
class KategorisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Kategori')
                    ->description(fn ($record): string => trim(
                    ($record->deskripsi ? $record->deskripsi . ' · ' : '') .
                    ($record->barang_count ?? 0) . ' barang'))  
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('barang_count')
                    ->label('Barang')
                    ->counts('barang')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state . ' barang')
                    ->sortable()
                    ->visibleFrom('sm'),
            ])
            ->defaultSort('nama')
            // Di HP baris tabel jadi kartu bertumpuk,
            // bukan tabel lebar yang harus digeser.
            ->stackedOnMobile()
            ->modifyQueryUsing(fn ($query) => $query->withCount('barang'))
            ->recordActions([
                EditAction::make(),
            ]);
    }
}