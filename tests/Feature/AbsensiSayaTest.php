<?php

namespace Tests\Feature;

use App\Filament\Pages\AbsensiSaya;
use App\Models\Absensi;
use App\Models\Anggota;
use App\Models\Role;
use App\Models\SesiAbsensi;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsensiSayaTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_only_sees_own_attendance_recap(): void
    {
        $anggotaRole = Role::query()->firstOrCreate(
            ['nama_role' => 'Anggota'],
            ['jenis_role' => 'dasar']
        );

        $user1 = User::factory()->create(['status_akun' => 'aktif']);
        $user2 = User::factory()->create(['status_akun' => 'aktif']);
        foreach ([$user1, $user2] as $user) {
            UserRole::query()->create([
                'id_user' => $user->id,
                'id_role' => $anggotaRole->id_role,
                'tanggal_mulai' => today(),
                'status' => 'aktif',
            ]);
        }

        $anggota1 = Anggota::query()->create([
            'id_user' => $user1->id,
            'nama' => 'Anggota 1',
            'nim' => 'OWN-001',
            'status_anggota' => 'aktif',
        ]);
        $anggota2 = Anggota::query()->create([
            'id_user' => $user2->id,
            'nama' => 'Anggota 2',
            'nim' => 'OWN-002',
            'status_anggota' => 'aktif',
        ]);
        $sesi1 = SesiAbsensi::query()->create([
            'id_user_pembuat' => $user1->id,
            'nama_sesi' => 'Sesi 1',
            'jenis_kegiatan' => 'rapat_rutin',
            'tanggal' => '2026-02-01',
            'status' => 'final',
        ]);
        $sesi2 = SesiAbsensi::query()->create([
            'id_user_pembuat' => $user2->id,
            'nama_sesi' => 'Sesi 2',
            'jenis_kegiatan' => 'rapat_rutin',
            'tanggal' => '2026-02-02',
            'status' => 'final',
        ]);
        Absensi::query()->create([
            'id_sesi' => $sesi1->id_sesi,
            'id_anggota' => $anggota1->id_anggota,
            'id_user_pencatat' => $user1->id,
            'waktu_absensi' => now(),
            'status_kehadiran' => 'hadir',
        ]);
        Absensi::query()->create([
            'id_sesi' => $sesi2->id_sesi,
            'id_anggota' => $anggota2->id_anggota,
            'id_user_pencatat' => $user2->id,
            'waktu_absensi' => now(),
            'status_kehadiran' => 'tidak_hadir',
        ]);

        $this->actingAs($user1);
        $data = app(AbsensiSaya::class)->getViewData();

        $this->assertSame(1, $data['absensis']->count());
        $this->assertSame($anggota1->id_anggota, $data['absensis']->first()->id_anggota);
        $this->assertSame(1, $data['total_hadir']);
        $this->assertSame(0, $data['total_tidak_hadir']);
    }
}
