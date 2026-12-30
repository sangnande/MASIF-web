<?php

namespace Tests\Feature;

use App\Filament\Resources\SesiAbsensiResource;
use App\Models\Anggota;
use App\Models\AturanPoin;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Keanggotaan;
use App\Models\Periode;
use App\Models\Poin;
use App\Models\SesiAbsensi;
use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;
use App\Services\PoinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionMethod;
use RuntimeException;
use Tests\TestCase;

class PoinServicePeriodTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_uses_registered_anggota_accounts(): void
    {
        $periodeSesi = $this->periode('2026/2027', 'nonaktif');
        $anggotaRole = Role::query()->firstOrCreate(
            ['nama_role' => 'Anggota'],
            ['jenis_role' => 'dasar']
        );
        $pembinaRole = Role::query()->firstOrCreate(
            ['nama_role' => 'Pembina'],
            ['jenis_role' => 'dasar']
        );

        $anggotaUser = User::factory()->create([
            'name' => 'Registered Anggota',
            'status_akun' => 'aktif',
        ]);
        UserRole::query()->create([
            'id_user' => $anggotaUser->id,
            'id_role' => $anggotaRole->id_role,
            'tanggal_mulai' => today(),
            'status' => 'aktif',
        ]);
        $anggotaSesi = $this->anggota('Registered Anggota', 'SES-001', $anggotaUser);

        $pembinaUser = User::factory()->create([
            'name' => 'Pembina',
            'status_akun' => 'aktif',
        ]);
        UserRole::query()->create([
            'id_user' => $pembinaUser->id,
            'id_role' => $pembinaRole->id_role,
            'tanggal_mulai' => today(),
            'status' => 'aktif',
        ]);

        $sesi = SesiAbsensi::query()->create([
            'id_periode' => $periodeSesi->id_periode,
            'id_user_pembuat' => User::factory()->create()->id,
            'nama_sesi' => 'Sesi Periode',
            'jenis_kegiatan' => 'rapat_rutin',
            'tanggal' => '2026-02-01',
            'status' => 'draf',
        ]);

        $method = new ReflectionMethod(SesiAbsensiResource::class, 'peserta');
        $method->setAccessible(true);
        $peserta = $method->invoke(null, $sesi);

        $this->assertSame([$anggotaSesi->id_anggota], $peserta->pluck('id_anggota')->all());
    }

    public function test_finalisasi_gives_points_only_to_present_members(): void
    {
        [$sesi, $anggotaHadir, $anggotaTidakHadir, $aturan] = $this->sesiDenganAnggota();

        app(PoinService::class)->finalisasi(
            $sesi,
            [$anggotaHadir->id_anggota],
            User::factory()->create()->id,
        );

        $this->assertSame('final', $sesi->fresh()->status);
        $this->assertSame(
            ['hadir'],
            $sesi->absensis()
                ->where('id_anggota', $anggotaHadir->id_anggota)
                ->pluck('status_kehadiran')
                ->all(),
        );
        $this->assertSame(
            ['tidak_hadir'],
            $sesi->absensis()
                ->where('id_anggota', $anggotaTidakHadir->id_anggota)
                ->pluck('status_kehadiran')
                ->all(),
        );
        $this->assertSame(1, Poin::query()->count());
        $this->assertSame(
            $anggotaHadir->id_anggota,
            Poin::query()->value('id_anggota'),
        );
        $this->assertSame($aturan->nilai_poin, (int) Poin::query()->value('jumlah_poin'));
    }

    public function test_finalisasi_twice_does_not_duplicate_points(): void
    {
        [$sesi, $anggotaHadir] = $this->sesiDenganAnggota();
        $userId = User::factory()->create()->id;

        app(PoinService::class)->finalisasi(
            $sesi,
            [$anggotaHadir->id_anggota],
            $userId,
        );

        try {
            app(PoinService::class)->finalisasi(
                $sesi,
                [$anggotaHadir->id_anggota],
                $userId,
            );
            $this->fail('Finalisasi kedua harus ditolak.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Sesi sudah final.', $exception->getMessage());
        }

        $this->assertSame(1, Poin::query()->count());
    }

    private function sesiDenganAnggota(): array
    {
        $periode = $this->periode('2026/2027', 'aktif');
        $divisi = Divisi::query()->create([
            'id_periode' => $periode->id_periode,
            'nama_divisi' => 'Divisi Sesi',
        ]);
        $jabatan = Jabatan::query()->create([
            'id_periode' => $periode->id_periode,
            'nama_jabatan' => 'Anggota',
        ]);
        $anggotaHadir = $this->anggota('Hadir', 'HAD-001');
        $anggotaTidakHadir = $this->anggota('Tidak Hadir', 'THD-001');
        $this->keanggotaan($anggotaHadir, $periode, $divisi, $jabatan);
        $this->keanggotaan($anggotaTidakHadir, $periode, $divisi, $jabatan);
        $aturan = AturanPoin::query()->create([
            'id_periode' => $periode->id_periode,
            'nama_aturan' => 'Hadir Rapat',
            'jenis_kegiatan' => 'rapat_rutin',
            'jenis_poin' => 'kehadiran',
            'jenis_penerima' => 'peserta',
            'nilai_poin' => 10,
            'status' => 'aktif',
        ]);
        $sesi = SesiAbsensi::query()->create([
            'id_periode' => $periode->id_periode,
            'id_user_pembuat' => User::factory()->create()->id,
            'nama_sesi' => 'Rapat',
            'jenis_kegiatan' => 'rapat_rutin',
            'tanggal' => '2026-02-01',
            'status' => 'draf',
        ]);

        return [$sesi, $anggotaHadir, $anggotaTidakHadir, $aturan];
    }

    private function periode(string $nama, string $status): Periode
    {
        return Periode::query()->create([
            'nama_periode' => $nama,
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'status' => $status,
        ]);
    }

    private function anggota(string $nama, string $nim, ?User $user = null): Anggota
    {
        $user ??= User::factory()->create();
        $anggotaRole = Role::query()->firstOrCreate(
            ['nama_role' => 'Anggota'],
            ['jenis_role' => 'dasar']
        );
        UserRole::query()->firstOrCreate(
            [
                'id_user' => $user->id,
                'id_role' => $anggotaRole->id_role,
            ],
            [
                'tanggal_mulai' => today(),
                'status' => 'aktif',
            ]
        );

        return Anggota::query()->create([
            'id_user' => $user->id,
            'nama' => $nama,
            'nim' => $nim,
            'status_anggota' => 'aktif',
        ]);
    }

    private function keanggotaan(
        Anggota $anggota,
        Periode $periode,
        Divisi $divisi,
        Jabatan $jabatan
    ): void {
        Keanggotaan::query()->create([
            'id_anggota' => $anggota->id_anggota,
            'id_periode' => $periode->id_periode,
            'id_divisi' => $divisi->id_divisi,
            'id_jabatan' => $jabatan->id_jabatan,
            'tanggal_mulai' => $periode->tanggal_mulai,
            'status' => 'aktif',
        ]);
    }
}
