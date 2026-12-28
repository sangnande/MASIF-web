<?php

namespace App\Filament\Widgets;

use App\Support\AnggaranSummary;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnggaranSummaryWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '30s';

    public ?string $tahunAnggaran = null;

    protected function getStats(): array
    {
        $summary = app(AnggaranSummary::class)->calculate(
            $this->tahunAnggaran === null || $this->tahunAnggaran === ''
                ? null
                : (int) $this->tahunAnggaran
        );

        $rupiah = fn (float $value): string => 'Rp '.number_format(
            $value,
            0,
            ',',
            '.'
        );

        return [
            Stat::make('Total Anggaran Awal', $rupiah($summary['total_awal']))
                ->color('primary'),
            Stat::make('Total Realisasi Pengeluaran', $rupiah($summary['total_realisasi']))
                ->color('warning'),
            Stat::make('Total Anggaran Tersisa', $rupiah($summary['total_sisa']))
                ->color($summary['total_sisa'] < 0 ? 'danger' : 'success'),
        ];
    }
}
