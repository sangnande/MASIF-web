<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $matrix = [
            'Anggota' => [
                'proker.view',
                'keuangan.view',
                'iuran.view',
                'sertifikat.open',
                'absensi.view_own',
                'poin.view_own',
            ],

            'Pembina' => [
                'proker.view',
                'keuangan.view',
            ],

            'Super Admin' => [
                'user.view',
                'user.manage',
                'role.assign',
                'anggota.manage',
                'periode.manage',
                'divisi.manage',
                'jabatan.manage',
                'anggaran.manage',
                'anggaran.delete',
                'anggaran.cancel',
                'iuran.view',
                'iuran.manage',
                'auditlog.view',
            ],

            'Admin Sekretaris' => [
                'proker.manage',
                'proker.publish',
                'proker.archive',
                'proposal_lpj.manage',
            ],

            // TODO-VALIDASI: profil.manage dan rekrutmen.manage
            // masih ditempatkan pada Admin PIK sampai keputusan A2.
            'Admin PIK' => [
                'berita.manage',
                'galeri.manage',
                'prestasi.manage',
                'sertifikat.manage',
                'profil.manage',
                'rekrutmen.manage',
            ],

            'Admin Pengkaderan' => [
                'sesi_absensi.manage',
                'absensi.manage',
                'absensi.view_all',
                'aturan_poin.manage',
                'poin.manage',
                'poin.view_all',
            ],

            'Admin Keuangan' => [
                'keuangan.view',
                'anggaran.manage',
                'anggaran.delete',
                'anggaran.cancel',
                'transaksi.manage',
                'transaksi.cancel',
		'iuran.manage',
                'auditlog.view',
            ],
        ];

        $managedCodes = collect($matrix)
            ->flatten()
            ->merge([
                'anggaran.view',
                'iuran.view',
                'iuran.manage',
            ])
            ->unique()
            ->values();

        foreach ($matrix as $roleName => $codes) {
            $role = Role::query()
                ->where('nama_role', $roleName)
                ->firstOrFail();

            $desiredIds = Permission::query()
                ->whereIn('kode_permission', $codes)
                ->pluck('id_permission');

            $managedIds = Permission::query()
                ->whereIn('kode_permission', $managedCodes)
                ->pluck('id_permission');

            $role->permissions()->detach(
                $managedIds->diff($desiredIds)->all()
            );
            $role->permissions()->syncWithoutDetaching($desiredIds->all());
        }

        $anggaranViewPermission = Permission::query()
            ->where('kode_permission', 'anggaran.view')
            ->firstOrFail();

        $iuranPermissions = Permission::query()
            ->whereIn('kode_permission', ['iuran.view', 'iuran.manage'])
            ->pluck('id_permission');

        foreach (Role::query()->get() as $role) {
            $role->permissions()->syncWithoutDetaching([
                $anggaranViewPermission->id_permission,
            ]);

            if (! in_array($role->nama_role, ['Super Admin', 'Admin Keuangan', 'Anggota'], true)) {
                $role->permissions()->detach($iuranPermissions->all());
            }
        }
    }
}
