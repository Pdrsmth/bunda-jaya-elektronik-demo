<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

/**
 * Tabel pengguna toko.
 *
 * Nama jadi info utama, username dan email kecil di
 * bawah nama. Password tidak pernah ditampilkan.
 * Hapus massal tidak ada.
 */
class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Pengguna')
                                    ->description(fn (User $record): string => trim(
                    '@' . $record->username . ' · ' . $record->role .
                    ' · ' . ($record->is_active ? 'Aktif' : 'Nonaktif') .
                    ($record->email ? ' · ' . $record->email : '')
                ))
                    ->searchable(['name', 'username', 'email'])
                    ->sortable()
                    ->weight(FontWeight::Bold),

                            TextColumn::make('role')
                ->label('Role')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Owner' => 'warning',
                    'Admin' => 'info',
                    default => 'gray',
                })
                ->visibleFrom('sm'),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Nonaktif')
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->visibleFrom('sm'),
            ])
            ->defaultSort('name')
            ->stackedOnMobile()
            ->filters([
                SelectFilter::make('role')
                    ->label('Role')
                    ->options(['Owner' => 'Owner', 'Admin' => 'Admin', 'Kasir' => 'Kasir']),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}