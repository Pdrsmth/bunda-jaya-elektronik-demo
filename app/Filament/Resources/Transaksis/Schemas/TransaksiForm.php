<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use App\Models\Barang;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

/**
 * Form kasir penjualan.
 *
 * Kasir hanya memilih barang dan jumlah. Harga jual selalu
 * diambil dari data barang di server, tidak bisa diketik,
 * supaya harga tidak bisa dimanipulasi dari form.
 *
 * Metode Kredit membuka kolom pelanggan dan uang muka,
 * piutangnya lahir otomatis saat transaksi tersimpan.
 */
class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('detail')
                    ->label('Barang yang Dijual')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->options(fn (): array => Barang::orderBy('nama')
                                ->get()
                                ->mapWithKeys(fn (Barang $barang): array => [
                                    $barang->id => $barang->nama . ' (stok ' . $barang->stok . ')',
                                ])
                                ->all())
                            ->searchable()
                            ->required()
                            ->live(),
                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->default(1)
                            ->live(onBlur: true),
                        Placeholder::make('harga_tampil')
                            ->label('Harga Jual')
                            ->content(function (Get $get): string {
                                $barang = Barang::find($get('barang_id'));

                                return $barang
                                    ? 'Rp' . number_format((float) $barang->harga_jual, 0, ',', '.')
                                    : '-';
                            }),
                        Placeholder::make('subtotal_tampil')
                            ->label('Subtotal')
                            ->content(function (Get $get): string {
                                $barang = Barang::find($get('barang_id'));
                                $subtotal = $barang
                                    ? (float) $barang->harga_jual * (float) $get('jumlah')
                                    : 0;

                                return 'Rp' . number_format($subtotal, 0, ',', '.');
                            }),
                    ])
                    ->columns(4)
                    ->minItems(1)
                    ->addActionLabel('Tambah Barang')
                    ->columnSpanFull(),
                Select::make('diskon_tipe')
                    ->label('Tipe Diskon')
                    ->options(['Nominal' => 'Nominal (Rp)', 'Persen' => 'Persen (%)'])
                    ->live(),
                TextInput::make('diskon_nilai')
                    ->label('Nilai Diskon')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->live(onBlur: true),
                Placeholder::make('total_tampil')
                    ->label('Total Bayar')
                    ->content(function (Get $get): string {
                        $subtotal = collect($get('detail') ?? [])->sum(function (array $item): float {
                            $barang = Barang::find($item['barang_id'] ?? null);

                            return $barang
                                ? (float) $barang->harga_jual * (float) ($item['jumlah'] ?? 0)
                                : 0;
                        });

                        $diskon = $get('diskon_tipe') === 'Persen'
                            ? $subtotal * min((float) $get('diskon_nilai'), 100) / 100
                            : min((float) $get('diskon_nilai'), $subtotal);

                        return 'Rp' . number_format($subtotal - $diskon, 0, ',', '.');
                    }),
                Select::make('metode_bayar')
                    ->label('Metode Bayar')
                    ->options([
                        'Tunai' => 'Tunai',
                        'Transfer' => 'Transfer',
                        'QRIS' => 'QRIS',
                        'Kredit' => 'Kredit',
                    ])
                    ->required()
                    ->default('Tunai')
                    ->live(),
                TextInput::make('jumlah_bayar')
                    ->label('Jumlah Bayar')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->visible(fn (Get $get): bool => $get('metode_bayar') !== 'Kredit')
                    ->required(fn (Get $get): bool => $get('metode_bayar') !== 'Kredit'),
                TextInput::make('pelanggan_nama')
                    ->label('Nama Pelanggan')
                    ->maxLength(200)
                    ->visible(fn (Get $get): bool => $get('metode_bayar') === 'Kredit')
                    ->required(fn (Get $get): bool => $get('metode_bayar') === 'Kredit'),
                TextInput::make('pelanggan_kontak')
                    ->label('Nomor HP Pelanggan')
                    ->maxLength(50)
                    ->visible(fn (Get $get): bool => $get('metode_bayar') === 'Kredit')
                    ->required(fn (Get $get): bool => $get('metode_bayar') === 'Kredit'),
                TextInput::make('uang_muka')
                    ->label('Uang Muka')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->visible(fn (Get $get): bool => $get('metode_bayar') === 'Kredit'),
                Select::make('dp_metode_bayar')
                    ->label('Metode Uang Muka')
                    ->options(['Tunai' => 'Tunai', 'Transfer' => 'Transfer', 'QRIS' => 'QRIS'])
                    ->default('Tunai')
                    ->visible(fn (Get $get): bool => $get('metode_bayar') === 'Kredit'),
            ]);
    }
}