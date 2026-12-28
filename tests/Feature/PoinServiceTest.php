<?php

namespace Tests\Feature;

use App\Models\{Anggota, AturanPoin, Divisi, Jabatan, Periode, SesiAbsensi, User};
use App\Services\PoinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PoinServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_finalisasi_dan_poin_tambahan_tidak_ganda(): void
    {
        $user = User::factory()->create();
        $periode = Periode::create(['nama_periode' => '2026/2027', 'tanggal_mulai' => '2026-09-01', 'status' => 'aktif']);
        $idPeriode = $periode->id_periode;
        $divisi = Divisi::create(['id_periode' => $idPeriode, 'nama_divisi' => 'Uji']);
        $jabatan = Jabatan::create(['id_periode' => $idPeriode, 'nama_jabatan' => 'Uji']);
        $anggota = Anggota::create(['id_user' => $user->id, 'nama' => 'Uji', 'nim' => '000001']);
        $anggota->keanggotaans()->create([
            'id_periode' => $idPeriode, 'id_divisi' => $divisi->id_divisi,
            'id_jabatan' => $jabatan->id_jabatan, 'tanggal_mulai' => '2026-09-01',
        ]);

        $aturan = ['id_periode' => $idPeriode, 'jenis_kegiatan' => 'rapat_rutin', 'jenis_penerima' => 'peserta'];
        AturanPoin::create($aturan + ['nama_aturan' => 'Hadir', 'jenis_poin' => 'kehadiran', 'nilai_poin' => 5]);
        $panitia = AturanPoin::create($aturan + ['nama_aturan' => 'Panitia', 'jenis_poin' => 'tambahan', 'nilai_poin' => 3]);

        $sesi = SesiAbsensi::create(['id_user_pembuat' => $user->id, 'nama_sesi' => 'Rapat', 'jenis_kegiatan' => 'rapat_rutin', 'tanggal' => '2026-12-28']);
        $layanan = app(PoinService::class);

        $layanan->finalisasi($sesi, [$anggota->id_anggota], $user->id);
        $layanan->tambahPoin($sesi, $anggota, $panitia, $user->id, 'Uji');
        $layanan->tambahPoin($sesi, $anggota, $panitia, $user->id, 'Uji');

        $this->assertEquals(8, $anggota->poins()->sum('jumlah_poin'));

        $this->expectException(RuntimeException::class);
        $layanan->finalisasi($sesi, [$anggota->id_anggota], $user->id);
    }
}
