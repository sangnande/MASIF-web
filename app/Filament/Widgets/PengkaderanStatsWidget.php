<?php

namespace App\Filament\Widgets;

use App\Models\Absensi;
use App\Models\AturanPoin;
use App\Models\Poin;
use App\Models\SesiAbsensi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PengkaderanStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Pengkaderan';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Sesi', SesiAbsensi::count())
                ->color('gray'),
            Stat::make('Sesi Final', SesiAbsensi::where('status', 'final')->count())
                ->color('success'),
            Stat::make('Absensi Hadir', Absensi::where('status_kehadiran', 'hadir')->count())
                ->color('success'),
            Stat::make('Absensi Tidak Hadir', Absensi::where('status_kehadiran', 'tidak_hadir')->count())
                ->color('danger'),
            Stat::make('Aturan Poin Aktif', AturanPoin::where('status', 'aktif')->count())
                ->color('info'),
            Stat::make('Total Poin', (int) Poin::sum('jumlah_poin'))
                ->color('warning'),
        ];
    }
}
