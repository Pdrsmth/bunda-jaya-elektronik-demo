<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Lima transaksi penjualan terakhir di dashboard.
 */
class TransaksiTerakhir extends TableWidget
{
    protected static ?string $heading = 'Transaksi Terakhir';

    protected static ?int $sort = 5;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Transaksi::query()
                ->with('kasir')
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->limit(5))
            ->columns([
                TextColumn::make('nomor')->label('Nomor'),
                TextColumn::make('kasir.name')->label('Kasir'),
                TextColumn::make('metode_bayar')->label('Metode')->badge(),
                TextColumn::make('total')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.')),
            ])
            ->paginated(false);
    }
}