<?php

namespace App\Filament\Widgets;

use App\Models\TransaksiKeuangan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KeuanganStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Transaksi';

    protected function getStats(): array
    {
        $valid = TransaksiKeuangan::query()->where('status', 'valid');

        return [
            Stat::make('Transaksi Valid', (clone $valid)->count())
                ->color('success'),
            Stat::make('Transaksi Dibatalkan', TransaksiKeuangan::where('status', 'dibatalkan')->count())
                ->color('danger'),
            Stat::make('Kas Masuk', 'Rp '.number_format(
                (float) (clone $valid)->where('jenis_transaksi', 'pemasukan')->sum('jumlah'),
                0,
                ',',
                '.'
            ))
                ->color('success'),
            Stat::make('Kas Keluar', 'Rp '.number_format(
                (float) (clone $valid)->where('jenis_transaksi', 'pengeluaran')->sum('jumlah'),
                0,
                ',',
                '.'
            ))
                ->color('warning'),
        ];
    }
}
