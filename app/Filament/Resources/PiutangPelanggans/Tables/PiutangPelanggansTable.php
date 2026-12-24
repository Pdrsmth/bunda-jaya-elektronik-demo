<?php

namespace App\Filament\Resources\PiutangPelanggans\Tables;

use App\Models\PembayaranPiutang;
use App\Models\PiutangPelanggan;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Filament\Support\Enums\FontWeight;

/**
 * Tabel piutang pelanggan plus tombol bayar cicilan.
 * Aturan sama dengan hutang: kunci baris, tidak boleh
 * melebihi sisa, Lunas sendiri saat sisa nol.
 */
class PiutangPelanggansTable
{
    public static function configure(Table $table): Table
    {
        return $table
           ->columns([
    TextColumn::make('pelanggan_nama')
        ->label('Pelanggan')
        ->description(fn (PiutangPelanggan $record): string => trim(
            ($record->transaksi?->nomor ?? '-') .
            ($record->pelanggan_kontak ? ' · ' . $record->pelanggan_kontak : '')
        ))
        ->searchable(['pelanggan_nama', 'pelanggan_kontak'])
        ->sortable()
        ->weight(FontWeight::Bold),

    TextColumn::make('total_piutang')
        ->label('Total')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->visibleFrom('md'),

    TextColumn::make('uang_muka')
        ->label('Uang Muka')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->visibleFrom('md'),

    TextColumn::make('sudah_dibayar')
        ->label('Sudah Dibayar')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->visibleFrom('md'),

    TextColumn::make('sisa_piutang')
        ->label('Sisa')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->weight(FontWeight::Bold),

    TextColumn::make('status')
        ->label('Status')
        ->badge()
        ->color(fn (string $state): string => $state === 'Lunas' ? 'success' : 'warning'),
])
            ->defaultSort('created_at', 'desc')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(['Belum Lunas' => 'Belum Lunas', 'Lunas' => 'Lunas'])
                    ->default('Belum Lunas'),
            ])
            ->recordActions([
                Action::make('bayar')
                    ->label('Bayar')
                    ->icon('heroicon-o-banknotes')
                    ->visible(fn (PiutangPelanggan $record): bool => $record->status === 'Belum Lunas')
                    ->authorize(fn (PiutangPelanggan $record): bool => auth()->user()->can('bayar', $record))
                    ->schema([
                        TextInput::make('jumlah_bayar')
                            ->label('Jumlah Bayar')
                            ->prefix('Rp')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                        Select::make('metode_bayar')
                            ->label('Metode Bayar')
                            ->options(['Tunai' => 'Tunai', 'Transfer' => 'Transfer', 'QRIS' => 'QRIS'])
                            ->required()
                            ->default('Tunai'),
                        DatePicker::make('tanggal_bayar')
                            ->label('Tanggal Bayar')
                            ->required()
                            ->default(today())
                            ->maxDate(today()),
                    ])
                    ->action(function (PiutangPelanggan $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $piutang = PiutangPelanggan::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($piutang->status === 'Lunas') {
                                throw ValidationException::withMessages([
                                    'jumlah_bayar' => 'Piutang ini sudah lunas.',
                                ]);
                            }

                            if ((float) $data['jumlah_bayar'] > (float) $piutang->sisa_piutang) {
                                throw ValidationException::withMessages([
                                    'jumlah_bayar' => 'Pembayaran melebihi sisa piutang Rp' . number_format((float) $piutang->sisa_piutang, 0, ',', '.') . '.',
                                ]);
                            }

                            PembayaranPiutang::create([
                                'piutang_id' => $piutang->id,
                                'tanggal_bayar' => $data['tanggal_bayar'],
                                'jumlah_bayar' => $data['jumlah_bayar'],
                                'metode_bayar' => $data['metode_bayar'],
                                'user_id' => auth()->id(),
                            ]);

                            $sisa = (float) $piutang->sisa_piutang - (float) $data['jumlah_bayar'];

                            $piutang->update([
                                'sudah_dibayar' => (float) $piutang->sudah_dibayar + (float) $data['jumlah_bayar'],
                                'sisa_piutang' => $sisa,
                                'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
                            ]);
                        });

                        Notification::make()
                            ->title('Pembayaran piutang tercatat')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}