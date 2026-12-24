<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

/**
 * Form pengguna, hanya bisa dibuka Admin lewat UserPolicy.
 *
 * Password wajib saat membuat akun, kosong saat edit berarti
 * tidak diganti. Role dan status aktif akun sendiri dikunci,
 * Admin tidak boleh menurunkan atau menonaktifkan dirinya,
 * sama seperti aturan API Fase 4.
 */
class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username')
                    ->label('Username')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(100),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Kosongkan saat edit bila password tidak diganti.'),
                Select::make('role')
                    ->label('Role')
                    ->options(['Owner' => 'Owner', 'Admin' => 'Admin', 'Kasir' => 'Kasir'])
                    ->required()
                    ->disabled(fn (?User $record): bool => $record?->id === auth()->id()),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true)
                    ->disabled(fn (?User $record): bool => $record?->id === auth()->id()),
            ]);
    }
}