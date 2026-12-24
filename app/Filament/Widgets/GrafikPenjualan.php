<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use Filament\Widgets\ChartWidget;

/**
 * Grafik omzet penjualan 7 hari terakhir di dashboard.
 * Hari tanpa penjualan tetap tampil sebagai nol supaya
 * trennya jujur, tidak melompat.
 */
class GrafikPenjualan extends ChartWidget
{
    protected ?string $heading = 'Omzet 7 Hari Terakhir';

    protected ?string $pollingInterval = null;

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $labels = [];
        $omzet = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);
            $labels[] = $tanggal->translatedFormat('D, j M');
            $omzet[] = (float) Transaksi::whereDate('tanggal', $tanggal)->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Omzet (Rp)',
                    'data' => $omzet,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}