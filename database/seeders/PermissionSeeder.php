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
            'poin.view_own', 'keuangan.view', 'anggaran.manage', 'transaksi.manage',
            'transaksi.cancel', 'auditlog.view',
        ];

        foreach ($permissions as $code) {
            Permission::query()->updateOrCreate(
                ['kode_permission' => $code],
                ['nama_permission' => $code, 'deskripsi' => null],
            );
        }
    }
}
