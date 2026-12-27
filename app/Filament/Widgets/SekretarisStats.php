<?php

namespace App\Filament\Widgets;

use App\Models\ProgramKerja;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SekretarisStats extends StatsOverviewWidget
{
    // Tidak muncul otomatis di dashboard utama; hanya dipasang di Dashboard Sekretaris
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Program Kerja';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Program Kerja', ProgramKerja::count())
                ->description('Tidak termasuk yang diarsipkan')
                ->color('gray'),
            Stat::make('Direncanakan', ProgramKerja::where('status', 'direncanakan')->count())
                ->color('gray'),
            Stat::make('Berjalan', ProgramKerja::where('status', 'berjalan')->count())
                ->color('info'),
            Stat::make('Terlaksana', ProgramKerja::where('status', 'terlaksana')->count())
                ->color('success'),
            Stat::make('Proposal Belum Selesai', ProgramKerja::where('status_proposal', 'belum_selesai')->count())
                ->description('Perlu ditindaklanjuti')
                ->color('warning'),
            Stat::make('LPJ Belum Selesai', ProgramKerja::where('status_lpj', 'belum_selesai')->count())
                ->description('Perlu ditindaklanjuti')
                ->color('warning'),
        ];
    }
}
