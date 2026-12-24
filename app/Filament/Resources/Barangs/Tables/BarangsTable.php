<?php

namespace App\Filament\Resources\Barangs\Tables;

use App\Models\Barang;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * Tabel barang.
 *
 * Di layar kecil yang tampil nama barang, harga jual,
 * dan stok. Kode, kategori, dan merek ditaruh kecil di
 * bawah nama. Harga beli dan status stok hanya tampil
 * di layar lebar supaya tabel mobile tidak sesak.
 */
class BarangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Barang')
                    ->description(fn (Barang $record): string => trim(
                        $record->kode . ' · ' .
                        ($record->kategori?->nama ?? '-') . ' · ' .
                        ($record->merek?->nama ?? '-')
                    ))
                    ->searchable(['nama', 'kode'])
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->wrap(),

                TextColumn::make('harga_beli')
                    ->label('Harga Beli')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->visibleFrom('lg'),

                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->formatStateUsing(fn (Barang $record): string => $record->stok . ' ' . $record->satuan)
                    ->color(fn (Barang $record): string => $record->stok <= 0
                        ? 'danger'
                        : ($record->stok <= $record->stok_minimum ? 'warning' : 'success'))
                    ->sortable(),

                TextColumn::make('status_stok')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn (Barang $record): string => $record->stok <= 0
                        ? 'Habis'
                        : ($record->stok <= $record->stok_minimum ? 'Menipis' : 'Aman'))
                    ->color(fn (string $state): string => match ($state) {
                        'Habis' => 'danger',
                        'Menipis' => 'warning',
                        default => 'success',
                    })
                    ->visibleFrom('md'),
            ])
            ->defaultSort('nama')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama'),
                SelectFilter::make('merek')
                    ->label('Merek')
                    ->relationship('merek', 'nama'),
                Filter::make('stok_menipis')
                    ->label('Stok menipis')
                    ->query(fn (Builder $query): Builder => $query->whereColumn('stok', '<=', 'stok_minimum')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}