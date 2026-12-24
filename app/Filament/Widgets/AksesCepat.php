<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

/**
 * Tombol akses cepat dashboard, satu klik ke halaman
 * kerja utama kasir dan Owner.
 */
class AksesCepat extends Widget
{
    protected string $view = 'filament.widgets.akses-cepat';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';
}