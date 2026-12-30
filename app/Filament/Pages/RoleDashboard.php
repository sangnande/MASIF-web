<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AnggaranSummaryWidget;
use App\Filament\Widgets\AnggotaStatsWidget;
use App\Filament\Widgets\KeuanganStatsWidget;
use App\Filament\Widgets\PikStatsWidget;
use App\Filament\Widgets\PembinaStatsWidget;
use App\Filament\Widgets\PengkaderanStatsWidget;
use App\Filament\Widgets\ProgramKerjaTerdekat;
use App\Filament\Widgets\SekretarisStats;
use App\Filament\Widgets\SuperAdminStatsWidget;
use Filament\Pages\Dashboard;
use Filament\Widgets\AccountWidget;

class RoleDashboard extends Dashboard
{
    protected static bool $isDiscovered = false;

    protected static string $routePath = '/';

    protected static ?string $title = 'Dasbor';

    protected static ?string $navigationLabel = 'Dasbor';

    protected string $view = 'filament.pages.role-dashboard';

    public static function canAccess(): bool
    {
        return auth()->user() !== null;
    }

    public function getWidgets(): array
    {
        $user = auth()->user();

        if ($user === null) {
            return [AccountWidget::class];
        }

        if ($user->isSuperAdmin()) {
            return [SuperAdminStatsWidget::class, AccountWidget::class];
        }

        if ($user->hasRole('Admin PIK')) {
            return [PikStatsWidget::class, AccountWidget::class];
        }

        if ($user->hasRole('Admin Sekretaris')) {
            return [
                SekretarisStats::class,
                ProgramKerjaTerdekat::class,
                AccountWidget::class,
            ];
        }

        if ($user->hasRole('Admin Keuangan')) {
            return [
                AnggaranSummaryWidget::class,
                KeuanganStatsWidget::class,
                AccountWidget::class,
            ];
        }

        if ($user->hasRole('Admin Pengkaderan')) {
            return [PengkaderanStatsWidget::class, AccountWidget::class];
        }

        if ($user->hasRole('Anggota')) {
            return [AnggotaStatsWidget::class, AccountWidget::class];
        }

        if ($user->hasRole('Pembina')) {
            return [PembinaStatsWidget::class, AccountWidget::class];
        }

        return [AccountWidget::class];
    }

    public function getRoleBadges(): array
    {
        $user = auth()->user();

        if ($user === null) {
            return [];
        }

        return $user->activeRoles()
            ->pluck('nama_role')
            ->all();
    }

    protected function getViewData(): array
    {
        return [
            'roleBadges' => $this->getRoleBadges(),
        ];
    }
}
