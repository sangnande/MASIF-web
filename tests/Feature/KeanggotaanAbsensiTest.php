<?php

namespace Tests\Feature;

use App\Models\{Anggota, AturanPoin, Divisi, Jabatan, Periode, SesiAbsensi, User};
use App\Services\PoinService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeanggotaanAbsensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tidak_hadir_koreksi_dan_peringkat(): void
    {
        $user = User::factory()->create();
        $periode = Periode::create(['nama_periode' => '2026/2027', 'tanggal_mulai' => '2026-09-01', 'status' => 'aktif']);
        $id = $periode->id_periode;
        $divisi = Divisi::create(['id_periode' => $id, 'nama_divisi' => 'Uji']);
        $jabatan = Jabatan::create(['id_periode' => $id, 'nama_jabatan' => 'Uji']);
        $anggota = Anggota::create(['id_user' => $user->id, 'nama' => 'Uji', 'nim' => '000001']);
        $anggota->keanggotaans()->create([
            'id_periode' => $id, 'id_divisi' => $divisi->id_divisi,
            'id_jabatan' => $jabatan->id_jabatan, 'tanggal_mulai' => '2026-09-01',
        ]);
        AturanPoin::create(['id_periode' => $id, 'nama_aturan' => 'Hadir', 'jenis_kegiatan' => 'rapat_rutin',
            'jenis_poin' => 'kehadiran', 'jenis_penerima' => 'peserta', 'nilai_poin' => 5]);
        $sesi = SesiAbsensi::create(['id_user_pembuat' => $user->id, 'nama_sesi' => 'Rapat',
            'jenis_kegiatan' => 'rapat_rutin', 'tanggal' => '2026-12-28']);
        $layanan = app(PoinService::class);

        $layanan->finalisasi($sesi, [], $user->id);
        $absensi = $sesi->absensis()->first();
        $this->assertSame('tidak_hadir', $absensi->status_kehadiran);
        $this->assertEquals(0, $anggota->poins()->sum('jumlah_poin'));

        $layanan->koreksiAbsensi($absensi, true, $user->id);
        $this->assertEquals(5, $layanan->peringkat($id)->first()->total_poin);

        $layanan->koreksiAbsensi($absensi->fresh(), false, $user->id);
        $this->assertEquals(0, $layanan->peringkat()->first()->total_poin);
    }

    public function test_nim_ganda_ditolak(): void
    {
        Anggota::create(['id_user' => User::factory()->create()->id, 'nama' => 'A', 'nim' => '000001']);

        $this->expectException(UniqueConstraintViolationException::class);
        Anggota::create(['id_user' => User::factory()->create()->id, 'nama' => 'B', 'nim' => '000001']);
    }
}
