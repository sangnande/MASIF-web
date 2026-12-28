<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'user.view', 'user.manage', 'role.assign', 'anggota.manage', 'periode.manage',
            'divisi.manage', 'jabatan.manage', 'proker.view', 'proker.manage', 'proker.publish',
            'proker.archive', 'proposal_lpj.manage', 'berita.manage', 'galeri.manage',
            'prestasi.manage', 'sertifikat.manage', 'sertifikat.open', 'profil.manage',
            'rekrutmen.manage', 'sesi_absensi.manage', 'absensi.manage', 'absensi.view_all',
            'absensi.view_own', 'aturan_poin.manage', 'poin.manage', 'poin.view_all',
            'poin.view_own', 'keuangan.view', 'anggaran.manage', 'anggaran.delete',
            'anggaran.cancel', 'transaksi.manage', 'transaksi.cancel',
            'anggaran.view', 'iuran.view', 'iuran.manage', 'auditlog.view',
        ];

        foreach ($permissions as $code) {
            $permission = Permission::query()
                ->where('kode_permission', $code)
                ->first();

            if ($permission === null) {
                Permission::query()->create([
                    'kode_permission' => $code,
                    'nama_permission' => $code,
                    'deskripsi' => null,
                ]);
            }
        }
    }
}
