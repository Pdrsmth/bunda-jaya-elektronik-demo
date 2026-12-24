<?php

namespace App\Filament\Resources\Pembelians\Tables;

use App\Models\Pembelian;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Tabel riwayat pembelian.
 *
 * Di HP cukup nomor, total, dan status bayar.
 * Tanggal dan supplier kecil di bawah nomor.
 * Pembelian tidak bisa diedit atau dihapus dari panel,
 * riwayat stok dan hutang harus tetap bisa ditelusuri.
 */
class PembeliansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->description(fn (Pembelian $record): string => $record->tanggal->format('d M Y') . ' · ' . ($record->supplier?->nama ?? '-'))
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('status_bayar')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Lunas' ? 'success' : 'warning'),

                TextColumn::make('metode_bayar')
                    ->label('Metode')
                    ->placeholder('-')
                    ->visibleFrom('md'),

                TextColumn::make('jatuh_tempo')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable()
                    ->visibleFrom('md'),

                TextColumn::make('user.name')
                    ->label('Dicatat Oleh')
                    ->searchable()
                    ->visibleFrom('md'),
            ])
            ->defaultSort('tanggal', 'desc')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('status_bayar')
                    ->label('Status Bayar')
                    ->options(['Lunas' => 'Lunas', 'Hutang' => 'Hutang']),
                SelectFilter::make('supplier')
                    ->label('Supplier')
                    ->relationship('supplier', 'nama'),
            ]);
    }
}