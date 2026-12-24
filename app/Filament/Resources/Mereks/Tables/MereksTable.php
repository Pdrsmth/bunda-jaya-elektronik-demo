<?php

namespace App\Filament\Resources\Mereks\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/**
 * Tabel merek barang.
 *
 * Yang ditampilkan nama merek dan jumlah barangnya.
 * Tanggal dibuat dan diubah tidak membantu kerja toko,
 * jadi tidak ditampilkan.
 */
class MereksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Merek')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('barang_count')
                    ->label('Barang')
                    ->counts('barang')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state . ' barang')
                    ->sortable(),
            ])
            ->defaultSort('nama')
            ->stackedOnMobile()
            ->recordActions([
                EditAction::make(),
            ]);
    }
}