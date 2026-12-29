<?php

namespace Tests\Feature;

use App\Contracts\AuditLogWriter;
use App\Models\{Absensi, Anggota, AturanPoin, Divisi, Jabatan, Keanggotaan, Periode, Poin, SesiAbsensi, User};
use App\Services\PoinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TestCase;

class PoinServiceTest extends TestCase
{
    use RefreshDatabase;

    private function bindFakeAuditLog(array &$events): void
    {
        $this->app->instance(AuditLogWriter::class, new class($events) implements AuditLogWriter {
            public function __construct(private array &$events) {}

            public function record(string $event, array $payload = []): void
            {
                $this->events[] = ['event' => $event, 'payload' => $payload];
            }
        });
    }

    public function test_periode_aktif_kedua_ditolak(): void
    {
        Periode::create([
            'nama_periode' => '2025/2026',
            'tanggal_mulai' => '2025-09-01',
            'tanggal_selesai' => '2026-08-31',
            'status' => 'aktif',
        ]);

        $this->expectException(ValidationException::class);

        Periode::create([
            'nama_periode' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-08-31',
            'status' => 'aktif',
        ]);
    }

    public function test_finalisasi_keterangan_otomatis_koreksi_poin_tambahan_rekap_dan_peringkat(): void
    {
        $events = [];
        $this->bindFakeAuditLog($events);

        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $periode = Periode::create([
            'nama_periode' => '2026/2027',
            'tanggal_mulai' => '2026-09-01',
            'tanggal_selesai' => '2027-08-31',
            'status' => 'aktif',
        ]);
        $divisi = Divisi::create(['id_periode' => $periode->id_periode, 'nama_divisi' => 'PSDM']);
        $jabatan = Jabatan::create(['id_periode' => $periode->id_periode, 'nama_jabatan' => 'Staff']);

        $anggotaA = Anggota::create(['id_user' => $userA->id, 'nama' => 'Ani', 'nim' => '2405102001', 'status_anggota' => 'aktif']);
        $anggotaB = Anggota::create(['id_user' => $userB->id, 'nama' => 'Budi', 'nim' => '2405102002', 'status_anggota' => 'aktif']);

        foreach ([$anggotaA, $anggotaB] as $anggota) {
            Keanggotaan::create([
                'id_anggota' => $anggota->id_anggota,
                'id_periode' => $periode->id_periode,
                'id_divisi' => $divisi->id_divisi,
                'id_jabatan' => $jabatan->id_jabatan,
                'tanggal_mulai' => '2026-09-01',
                'status' => 'aktif',
            ]);
        }

        $aturanHadir = AturanPoin::create([
            'id_periode' => $periode->id_periode,
            'nama_aturan' => 'Hadir Rapat',
            'jenis_kegiatan' => 'rapat',
            'jenis_poin' => 'kehadiran',
            'jenis_penerima' => 'anggota',
            'nilai_poin' => 10,
            'status' => 'aktif',
        ]);

        $aturanTambahan = AturanPoin::create([
            'id_periode' => $periode->id_periode,
            'nama_aturan' => 'Panitia Inti',
            'jenis_kegiatan' => 'rapat',
            'jenis_poin' => 'tambahan',
            'jenis_penerima' => 'panitia',
            'nilai_poin' => 25,
            'status' => 'aktif',
        ]);

        $sesi = SesiAbsensi::create([
            'id_user_pembuat' => $userA->id,
            'nama_sesi' => 'Rapat Koordinasi',
            'jenis_kegiatan' => 'rapat',
            'tanggal' => '2026-10-10',
            'status' => 'draf',
        ]);

        $service = app(PoinService::class);
        $service->finalisasi($sesi, [$anggotaA->id_anggota], $userA->id);

        $poinAni = Poin::where('id_anggota', $anggotaA->id_anggota)->where('id_aturan_poin', $aturanHadir->id_aturan_poin)->firstOrFail();
        $this->assertSame('Kehadiran: Rapat Koordinasi', $poinAni->keterangan);
        $this->assertSame(10, (int) $poinAni->jumlah_poin);

        // Finalisasi ulang ditolak
        $this->expectException(RuntimeException::class);
        $service->finalisasi($sesi, [$anggotaA->id_anggota], $userA->id);
    }
}