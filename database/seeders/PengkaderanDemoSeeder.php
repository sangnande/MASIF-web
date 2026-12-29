<?php

namespace Database\Seeders;

use App\Models\{Anggota, AturanPoin, Divisi, Jabatan, Keanggotaan, Periode, Role, User};
use App\Services\RoleAssignmentService;
use Illuminate\Database\Seeder;

/** Data uji lokal: php artisan db:seed --class=PengkaderanDemoSeeder */
class PengkaderanDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $periode = Periode::where('status', 'aktif')->first() ?? Periode::create([
            'nama_periode' => '2026/2027', 'tanggal_mulai' => '2026-09-01', 'tanggal_selesai' => '2027-08-31', 'status' => 'aktif',
        ]);
        $id = $periode->id_periode;
        $divisi = Divisi::firstOrCreate(['id_periode' => $id, 'nama_divisi' => 'Divisi Demo']);
        $jabatan = Jabatan::firstOrCreate(['id_periode' => $id, 'nama_jabatan' => 'Staf Demo']);

        foreach (['pengkaderan' => 'Admin Pengkaderan', 'andi' => null, 'bela' => null] as $nama => $admin) {
            $user = User::firstWhere('email', "$nama@demo.test")
                ?? User::factory()->create(['name' => ucfirst($nama), 'email' => "$nama@demo.test", 'username' => "demo_$nama"]);
            foreach (array_filter(['Anggota', $admin]) as $role) {
                if (! $user->hasRole($role)) {
                    app(RoleAssignmentService::class)->assign($user, Role::where('nama_role', $role)->firstOrFail());
                }
            }
            if ($admin) {
                continue;
            }

            $anggota = Anggota::firstOrCreate(['id_user' => $user->id], ['nama' => ucfirst($nama), 'nim' => "DEMO-$nama"]);
            Keanggotaan::firstOrCreate(['id_anggota' => $anggota->id_anggota, 'id_periode' => $id],
                ['id_divisi' => $divisi->id_divisi, 'id_jabatan' => $jabatan->id_jabatan, 'tanggal_mulai' => $periode->tanggal_mulai, 'status' => 'aktif']);
        }

        AturanPoin::firstOrCreate(['nama_aturan' => 'Hadir rapat rutin', 'id_periode' => $id],
            ['jenis_poin' => 'kehadiran', 'jenis_kegiatan' => 'rapat_rutin', 'jenis_penerima' => 'peserta', 'nilai_poin' => 10, 'status' => 'aktif']);
    }
}
