<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ProgramKerjaTerdekat;
use App\Filament\Widgets\SekretarisStats;
use BackedEnum;
use Filament\Pages\Dashboard;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class DashboardSekretaris extends Dashboard
{
    protected static string $routePath = 'dashboard-sekretaris';

    protected static ?string $title = 'Dashboard Sekretaris';

    protected static ?string $navigationLabel = 'Dashboard Sekretaris';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Sekretariat';

    protected static ?int $navigationSort = -1;

    /**
     * Pembatasan akses dashboard mengikuti permission Program Kerja.
     */
    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('proker.manage') ?? false;
    }

    /**
     * Widget yang ditampilkan di dashboard ini.
     */
    public function getWidgets(): array
    {
        return [
            SekretarisStats::class,
            ProgramKerjaTerdekat::class,
        ];
    }
}
