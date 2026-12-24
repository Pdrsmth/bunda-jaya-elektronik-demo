<?php

namespace App\Filament\Resources\Transaksis\Tables;

use App\Models\Transaksi;
use Filament\Actions\Action;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Tabel riwayat penjualan.
 *
 * Di HP cukup nomor, total, dan metode bayar.
 * Rincian subtotal, diskon, dibayar, dan kembalian
 * hanya tampil di layar lebar. Riwayat tidak bisa
 * diedit atau dihapus dari panel.
 */
class TransaksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor')
                    ->label('Nomor')
                    ->description(fn (Transaksi $record): string => $record->tanggal->format('d M Y H:i') . ' · ' . ($record->kasir?->name ?? '-'))
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->visibleFrom('md'),

                TextColumn::make('diskon_amount')
                    ->label('Diskon')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->visibleFrom('md'),

                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->weight(FontWeight::Bold),

                TextColumn::make('metode_bayar')
                    ->label('Metode')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Kredit' ? 'warning' : 'success'),

                TextColumn::make('jumlah_bayar')
                    ->label('Dibayar')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->visibleFrom('md'),

                TextColumn::make('kembalian')
                    ->label('Kembalian')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->visibleFrom('md'),
            ])
            ->defaultSort('tanggal', 'desc')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('metode_bayar')
                    ->label('Metode Bayar')
                    ->options([
                        'Tunai' => 'Tunai',
                        'Transfer' => 'Transfer',
                        'QRIS' => 'QRIS',
                        'Kredit' => 'Kredit',
                    ]),
            ])
            ->recordActions([
                Action::make('struk')
                    ->label('Struk')
                    ->icon('heroicon-o-printer')
                    ->url(fn (Transaksi $record): string => route('struk.cetak', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}