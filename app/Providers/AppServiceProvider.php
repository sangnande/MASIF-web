<?php

namespace App\Providers;

use App\Contracts\AuditLogWriter;
use App\Logging\LogAuditLogWriter;
use App\Models\User;
use App\Models\UserRole;
use App\Policies\AbsensiPolicy;
use App\Policies\AnggaranPolicy;
use App\Policies\AnggotaPolicy;
use App\Policies\AturanPoinPolicy;
use App\Policies\IuranKasPolicy;
use App\Policies\AuditLogPolicy;
use App\Policies\BeritaPolicy;
use App\Policies\DivisiPolicy;
use App\Policies\GaleriPolicy;
use App\Policies\JabatanPolicy;
use App\Policies\PeriodePolicy;
use App\Policies\PoinPolicy;
use App\Policies\PrestasiPolicy;
use App\Policies\ProfilPolicy;
use App\Policies\ProgramKerjaPolicy;
use App\Policies\ProposalLpjPolicy;
use App\Policies\RekrutmenPolicy;
use App\Policies\SertifikatPolicy;
use App\Policies\SesiAbsensiPolicy;
use App\Policies\TransaksiKeuanganPolicy;
use App\Policies\UserPolicy;
use App\Policies\UserRolePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuditLogWriter::class, LogAuditLogWriter::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([
            'user.view', 'user.manage', 'role.assign', 'anggota.manage', 'periode.manage',
            'divisi.manage', 'jabatan.manage', 'proker.view', 'proker.manage', 'proker.publish',
            'proker.archive', 'proposal_lpj.manage', 'berita.manage', 'galeri.manage',
            'prestasi.manage', 'sertifikat.manage', 'sertifikat.open', 'profil.manage',
            'rekrutmen.manage', 'sesi_absensi.manage', 'absensi.manage', 'absensi.view_all',
            'absensi.view_own', 'aturan_poin.manage', 'poin.manage', 'poin.view_all',
            'poin.view_own', 'keuangan.view', 'transaksi.manage', 'transaksi.cancel',
            'auditlog.view',
        ] as $permission) {
            Gate::define($permission, fn (User $user): bool => $user->hasPermission($permission));
        }

        Gate::define('anggaran.view', fn (User $user): bool => $user->canViewAnggaran());
        Gate::define('anggaran.manage', fn (User $user): bool => $user->canManageAnggaran());
        Gate::define('anggaran.delete', fn (User $user): bool => $user->canManageAnggaran());
        Gate::define('anggaran.cancel', fn (User $user): bool => $user->canManageAnggaran());
        Gate::define('iuran.view', fn (User $user): bool => $user->canViewIuranKas());
        Gate::define('iuran.manage', fn (User $user): bool => $user->canManageIuranKas());

        foreach ([
            'App\Models\Anggota' => AnggotaPolicy::class,
            'App\Models\Periode' => PeriodePolicy::class,
            'App\Models\Divisi' => DivisiPolicy::class,
            'App\Models\Jabatan' => JabatanPolicy::class,
            'App\Models\ProgramKerja' => ProgramKerjaPolicy::class,
            'App\Models\ProposalLpj' => ProposalLpjPolicy::class,
            'App\Models\Berita' => BeritaPolicy::class,
            'App\Models\Galeri' => GaleriPolicy::class,
            'App\Models\Prestasi' => PrestasiPolicy::class,
            'App\Models\Sertifikat' => SertifikatPolicy::class,
            'App\Models\Profil' => ProfilPolicy::class,
            'App\Models\Rekrutmen' => RekrutmenPolicy::class,
            'App\Models\SesiAbsensi' => SesiAbsensiPolicy::class,
            'App\Models\Absensi' => AbsensiPolicy::class,
            'App\Models\Poin' => PoinPolicy::class,
            'App\Models\AturanPoin' => AturanPoinPolicy::class,
            'App\Models\Anggaran' => AnggaranPolicy::class,
            'App\Models\IuranKas' => IuranKasPolicy::class,
            'App\Models\TransaksiKeuangan' => TransaksiKeuanganPolicy::class,
            User::class => UserPolicy::class,
            UserRole::class => UserRolePolicy::class,
            'App\Models\AuditLog' => AuditLogPolicy::class,
        ] as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
