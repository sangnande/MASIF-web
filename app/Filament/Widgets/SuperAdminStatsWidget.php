<?php

namespace App\Filament\Widgets;

use App\Models\Anggota;
use App\Models\AuditLog;
use App\Models\Periode;
use App\Models\Role;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SuperAdminStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $heading = 'Ringkasan Super Admin';

    protected function getStats(): array
    {
        return [
            Stat::make('User', User::count())
                ->color('primary'),
            Stat::make('Role', Role::count())
                ->color('info'),
            Stat::make('Anggota', Anggota::count())
                ->color('success'),
            Stat::make('Periode', Periode::count())
                ->color('warning'),
            Stat::make('Audit Log', AuditLog::count())
                ->color('gray'),
        ];
    }
}
