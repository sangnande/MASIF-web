<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Sertifikat;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PikStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan PIK';

    protected function getStats(): array
    {
        return [
            Stat::make('Berita Terbit', Berita::terbit()->count())
                ->color('success'),
            Stat::make('Galeri Terbit', Galeri::terbit()->count())
                ->color('success'),
            Stat::make('Sertifikat Terbit', Sertifikat::terbit()->count())
                ->color('success'),
            Stat::make('Sertifikat Draft', Sertifikat::where('status', Sertifikat::STATUS_DRAFT)->count())
                ->color('warning'),
        ];
    }
}
