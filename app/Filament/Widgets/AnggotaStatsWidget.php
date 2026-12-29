<?php

namespace App\Filament\Widgets;

use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Poin;
use App\Models\ProgramKerja;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnggotaStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Anggota';

    protected function getStats(): array
    {
        $anggota = Anggota::query()
            ->where('id_user', auth()->id())
            ->first();

        $anggotaId = $anggota?->id_anggota;

        return [
            Stat::make('Profil Anggota', $anggota ? 'Terhubung' : 'Belum Terhubung')
                ->color($anggota ? 'success' : 'warning'),
            Stat::make('Absensi Saya', $anggotaId
                ? Absensi::where('id_anggota', $anggotaId)->count()
                : 0)
                ->color('info'),
            Stat::make('Total Poin Saya', $anggotaId
                ? (int) Poin::where('id_anggota', $anggotaId)->sum('jumlah_poin')
                : 0)
                ->color('warning'),
            Stat::make('Program Kerja Terlaksana', ProgramKerja::where('status', 'terlaksana')->count())
                ->color('success'),
        ];
    }
}
