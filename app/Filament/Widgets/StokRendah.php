<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Peringatan stok rendah di dashboard, lima barang
 * paling kritis lebih dulu.
 */
class StokRendah extends TableWidget
{
    protected static ?string $heading = 'Peringatan Stok Rendah';

    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Barang::query()
                ->whereColumn('stok', '<=', 'stok_minimum')
                ->orderBy('stok')
                ->orderBy('nama')
                ->limit(5))
            ->columns([
                TextColumn::make('nama')->label('Barang'),
                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 0 ? 'danger' : 'warning')
                    ->formatStateUsing(fn (int $state): string => $state <= 0 ? 'Habis' : 'Sisa ' . $state),
                TextColumn::make('stok_minimum')->label('Minimum'),
            ])
            ->paginated(false);
    }
}