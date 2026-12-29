<?php

namespace App\Filament\Widgets;

use App\Models\ProgramKerja;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PembinaStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Pembina';

    protected function getStats(): array
    {
        return [
            Stat::make('Role Aktif', 'Pembina')
                ->color('primary'),
            Stat::make('Program Kerja Terlaksana', ProgramKerja::where('status', 'terlaksana')->count())
                ->color('success'),
            Stat::make('Program Kerja Berjalan', ProgramKerja::where('status', 'berjalan')->count())
                ->color('info'),
            Stat::make('Program Kerja Direncanakan', ProgramKerja::where('status', 'direncanakan')->count())
                ->color('gray'),
        ];
    }
}
