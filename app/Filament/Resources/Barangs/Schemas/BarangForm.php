<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

/**
 * Form barang.
 *
 * Kategori dan merek dipilih dari nama, bukan nomor ID.
 * Kode wajib unik, harga dan stok tidak boleh negatif.
 * Stok di sini stok awal atau koreksi manual, perubahan stok
 * sehari-hari lewat pembelian dan penjualan.
 */
class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode')
                    ->label('Kode')
                    ->required()
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->maxLength(200),
                Select::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('merek_id')
                    ->label('Merek')
                    ->relationship('merek', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('satuan')
                    ->label('Satuan')
                    ->required()
                    ->maxLength(20)
                    ->default('Unit'),
                TextInput::make('harga_beli')
                    ->label('Harga Beli')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->default(0),
                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->default(0),
                TextInput::make('stok')
                    ->label('Stok')
                    ->integer()
                    ->minValue(0)
                    ->required()
                    ->default(0),
                TextInput::make('stok_minimum')
                    ->label('Stok Minimum')
                    ->integer()
                    ->minValue(0)
                    ->required()
                    ->default(1),

                FileUpload::make('foto')
                    ->label('Foto Barang')
                    ->image()
                    ->disk('public')
                    ->directory('barang')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->helperText('Foto tampil di web resmi, tidak tampil di POS.')
                    ->columnSpanFull(),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
            ]);
    }
}