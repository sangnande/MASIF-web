<?php

namespace App\Filament\Pages;

use App\Models\Absensi;
use App\Services\AnggotaAccountService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class AbsensiSaya extends Page
{
    protected string $view = 'filament.pages.absensi-saya';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Akunku';

    protected static ?string $navigationLabel = 'Rekap Absensi Saya';

    protected static ?string $title = 'Rekap Absensi Saya';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && $user->hasRole('Anggota')
            && $user->hasPermission('absensi.view_own');
    }

    public function getViewData(): array
    {
        $user = auth()->user();
        $anggota = $user
            ? app(AnggotaAccountService::class)->ensureForUser($user)
            : null;

        $absensis = $anggota
            ? Absensi::query()
                ->where('id_anggota', $anggota->id_anggota)
                ->with('sesi')
                ->orderByDesc('waktu_absensi')
                ->get()
            : collect();

        return [
            'anggota' => $anggota,
            'absensis' => $absensis,
            'total_hadir' => $absensis
                ->where('status_kehadiran', 'hadir')
                ->count(),
            'total_tidak_hadir' => $absensis
                ->where('status_kehadiran', 'tidak_hadir')
                ->count(),
            'total_sesi' => $absensis->count(),
        ];
    }
}
