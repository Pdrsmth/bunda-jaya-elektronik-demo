<?php

namespace App\Filament\Resources\HutangSuppliers\Tables;

use App\Models\HutangSupplier;
use App\Models\PembayaranHutang;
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
 * Tabel hutang supplier plus tombol bayar cicilan.
 *
 * Status tempo dihitung dari jatuh tempo: Terlambat,
 * Jatuh Tempo Hari Ini, Segera Jatuh Tempo, Belum Jatuh Tempo.
 * Pembayaran dikunci barisnya dan tidak boleh melebihi sisa.
 */
class HutangSuppliersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
    TextColumn::make('supplier.nama')
        ->label('Supplier')
        ->description(fn (HutangSupplier $record): string => ($record->pembelian?->nomor ?? '-') . ' · Jatuh tempo ' . $record->jatuh_tempo->format('d M Y'))
        ->searchable()
        ->sortable()
        ->weight(FontWeight::Bold),

    TextColumn::make('total_hutang')
        ->label('Total Hutang')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->visibleFrom('md'),

    TextColumn::make('sudah_dibayar')
        ->label('Sudah Dibayar')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->visibleFrom('md'),

    TextColumn::make('sisa_hutang')
        ->label('Sisa')
        ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
        ->sortable()
        ->weight(FontWeight::Bold),

    TextColumn::make('status_tempo')
        ->label('Tempo')
        ->badge()
        ->getStateUsing(function (HutangSupplier $record): string {
            if ($record->status === 'Lunas') {
                return 'Lunas';
            }

            return match (true) {
                $record->jatuh_tempo->isPast() && ! $record->jatuh_tempo->isToday() => 'Terlambat',
                $record->jatuh_tempo->isToday() => 'Jatuh Tempo Hari Ini',
                $record->jatuh_tempo->lte(today()->addDays(7)) => 'Segera Jatuh Tempo',
                default => 'Belum Jatuh Tempo',
            };
        })
        ->color(fn (string $state): string => match ($state) {
            'Terlambat' => 'danger',
            'Jatuh Tempo Hari Ini', 'Segera Jatuh Tempo' => 'warning',
            'Lunas' => 'success',
            default => 'gray',
        })
        ->visibleFrom('md'),

    TextColumn::make('status')
        ->label('Status')
        ->badge()
        ->color(fn (string $state): string => $state === 'Lunas' ? 'success' : 'warning'),
])
            ->defaultSort('jatuh_tempo')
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
                    ->visible(fn (HutangSupplier $record): bool => $record->status === 'Belum Lunas')
                    ->authorize(fn (HutangSupplier $record): bool => auth()->user()->can('bayar', $record))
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
                    ->action(function (HutangSupplier $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $hutang = HutangSupplier::whereKey($record->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($hutang->status === 'Lunas') {
                                throw ValidationException::withMessages([
                                    'jumlah_bayar' => 'Hutang ini sudah lunas.',
                                ]);
                            }

                            if ((float) $data['jumlah_bayar'] > (float) $hutang->sisa_hutang) {
                                throw ValidationException::withMessages([
                                    'jumlah_bayar' => 'Pembayaran melebihi sisa hutang Rp' . number_format((float) $hutang->sisa_hutang, 0, ',', '.') . '.',
                                ]);
                            }

                            PembayaranHutang::create([
                                'hutang_id' => $hutang->id,
                                'tanggal_bayar' => $data['tanggal_bayar'],
                                'jumlah_bayar' => $data['jumlah_bayar'],
                                'metode_bayar' => $data['metode_bayar'],
                                'user_id' => auth()->id(),
                            ]);

                            $sisa = (float) $hutang->sisa_hutang - (float) $data['jumlah_bayar'];

                            $hutang->update([
                                'sudah_dibayar' => (float) $hutang->sudah_dibayar + (float) $data['jumlah_bayar'],
                                'sisa_hutang' => $sisa,
                                'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
                            ]);
                        });

                        Notification::make()
                            ->title('Pembayaran hutang tercatat')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}