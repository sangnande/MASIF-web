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
            'Anggota' => ['proker.view', 'keuangan.view', 'sertifikat.open', 'absensi.view_own', 'poin.view_own'],
            'Pembina' => ['proker.view', 'keuangan.view'],
            'Super Admin' => ['user.view', 'user.manage', 'role.assign', 'anggota.manage', 'periode.manage', 'divisi.manage', 'jabatan.manage', 'auditlog.view'],
            'Admin Sekretaris' => ['proker.manage', 'proker.publish', 'proker.archive', 'proposal_lpj.manage'],
            // TODO-VALIDASI: profil.manage dan rekrutmen.manage masih ditempatkan pada Admin PIK sampai keputusan A2.
            'Admin PIK' => ['berita.manage', 'galeri.manage', 'prestasi.manage', 'sertifikat.manage', 'profil.manage', 'rekrutmen.manage'],
            'Admin Pengkaderan' => ['sesi_absensi.manage', 'absensi.manage', 'absensi.view_all', 'aturan_poin.manage', 'poin.manage', 'poin.view_all'],
            'Admin Keuangan' => ['keuangan.view', 'anggaran.manage', 'transaksi.manage', 'transaksi.cancel'],
        ];

        foreach ($matrix as $roleName => $codes) {
            $role = Role::query()->where('nama_role', $roleName)->firstOrFail();
            $role->permissions()->sync(
                Permission::query()->whereIn('kode_permission', $codes)->pluck('id_permission')->all()
            );
        }
    }
}
