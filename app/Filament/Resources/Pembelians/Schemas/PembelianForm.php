<?php

namespace App\Filament\Resources\Pembelians\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

/**
 * Form pembelian barang dari supplier.
 *
 * Nomor, total, dan pencatat diisi server saat simpan,
 * bukan diketik user. Daftar barang memakai repeater:
 * satu baris satu barang, subtotal dihitung dari
 * jumlah kali harga beli.
 *
 * Aturan sama dengan API Fase 5: tanggal tidak boleh masa
 * depan, Lunas wajib metode bayar, Hutang wajib jatuh tempo
 * dan jatuh tempo tidak boleh sebelum tanggal pembelian.
 */
class PembelianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->label('Tanggal')
                    ->required()
                    ->default(today())
                    ->maxDate(today()),
                Select::make('supplier_id')
                    ->label('Supplier')
                    ->relationship('supplier', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('status_bayar')
                    ->label('Status Bayar')
                    ->options(['Lunas' => 'Lunas', 'Hutang' => 'Hutang'])
                    ->required()
                    ->default('Lunas')
                    ->live(),
                Select::make('metode_bayar')
                    ->label('Metode Bayar')
                    ->options(['Tunai' => 'Tunai', 'Transfer' => 'Transfer', 'QRIS' => 'QRIS'])
                    ->visible(fn (Get $get): bool => $get('status_bayar') === 'Lunas')
                    ->required(fn (Get $get): bool => $get('status_bayar') === 'Lunas'),
                DatePicker::make('jatuh_tempo')
                    ->label('Jatuh Tempo')
                    ->visible(fn (Get $get): bool => $get('status_bayar') === 'Hutang')
                    ->required(fn (Get $get): bool => $get('status_bayar') === 'Hutang')
                    ->minDate(fn (Get $get) => $get('tanggal')),
                Repeater::make('detail')
                    ->label('Barang yang Dibeli')
                    ->relationship('detail')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->default(1)
                            ->live(onBlur: true),
                        TextInput::make('harga_beli')
                            ->label('Harga Beli')
                            ->prefix('Rp')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->live(onBlur: true),
                        Placeholder::make('subtotal_tampil')
                            ->label('Subtotal')
                            ->content(fn (Get $get): string => 'Rp' . number_format(
                                (float) $get('jumlah') * (float) $get('harga_beli'),
                                0, ',', '.'
                            )),
                    ])
                    ->columns(4)
                    ->minItems(1)
                    ->addActionLabel('Tambah Barang')
                    ->mutateRelationshipDataBeforeCreateUsing(function (array $data): array {
                        // Subtotal selalu dihitung server dari jumlah
                        // dan harga, tidak percaya angka dari form.
                        $data['subtotal'] = (float) $data['jumlah'] * (float) $data['harga_beli'];

                        return $data;
                    })
                    ->columnSpanFull(),
                Placeholder::make('total_tampil')
                    ->label('Total Pembelian')
                    ->content(function (Get $get): string {
                        $total = collect($get('detail') ?? [])
                            ->sum(fn (array $item): float => (float) ($item['jumlah'] ?? 0) * (float) ($item['harga_beli'] ?? 0));

                        return 'Rp' . number_format($total, 0, ',', '.');
                    }),
            ]);
    }
}