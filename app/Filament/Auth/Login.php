<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Halaman login panel Bunda Jaya.
 *
 * Sama seperti login bawaan Filament, bedanya identitas yang dipakai
 * username, bukan email, mengikuti akun toko yang sudah ada.
 * Pemeriksaan akun aktif dilakukan di User::canAccessPanel().
 */
class Login extends BaseLogin
{
    protected string $view = 'filament.auth.login';

    protected ?string $heading = 'Selamat datang';

    protected ?string $subheading = 'Masuk dengan akun toko lu.';

    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = '7xl';

public function getHeading(): string
{
    return '';
}

public function getSubheading(): ?string
{
    return null;
}

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('username')
                ->label('Username')
                ->required()
                ->autocomplete()
                ->autofocus(),
            $this->getPasswordFormComponent(),
            $this->getRememberFormComponent(),
        ]);
    }

    /**
     * Kredensial yang dicek ke database memakai kolom username.
     */
    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'username' => $data['username'],
            'password' => $data['password'],
        ];
    }

    /**
     * Pesan gagal login diarahkan ke kolom username,
     * bukan email seperti bawaan Filament.
     */
    protected function throwFailureValidationException(): never
    
    {
        throw ValidationException::withMessages([
            'data.username' => 'Username atau password salah.',
        ]);
    }
}