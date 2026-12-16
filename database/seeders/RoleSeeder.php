<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama_role' => 'Anggota', 'jenis_role' => 'dasar', 'deskripsi' => 'Role dasar anggota organisasi.'],
            ['nama_role' => 'Pembina', 'jenis_role' => 'dasar', 'deskripsi' => 'Role dasar pembina organisasi.'],
            ['nama_role' => 'Super Admin', 'jenis_role' => 'admin', 'deskripsi' => 'Pengelola akun dan struktur organisasi.'],
            ['nama_role' => 'Admin Sekretaris', 'jenis_role' => 'admin', 'deskripsi' => 'Pengelola program kerja dan proposal/LPJ.'],
            ['nama_role' => 'Admin PIK', 'jenis_role' => 'admin', 'deskripsi' => 'Pengelola konten PIK.'],
            ['nama_role' => 'Admin Pengkaderan', 'jenis_role' => 'admin', 'deskripsi' => 'Pengelola absensi dan poin.'],
            ['nama_role' => 'Admin Keuangan', 'jenis_role' => 'admin', 'deskripsi' => 'Pengelola keuangan.'],
        ] as $role) {
            Role::query()->updateOrCreate(['nama_role' => $role['nama_role']], $role);
        }
    }
}
