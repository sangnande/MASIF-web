<?php

namespace App\Services;

use App\Contracts\AuditLogWriter;
use App\Models\Anggota;
use App\Models\AturanPoin;
use App\Models\Periode;
use App\Models\Poin;
use App\Models\SesiAbsensi;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PoinService
{
    public function __construct(private readonly AuditLogWriter $auditLog) {}

    public function finalisasi(SesiAbsensi $sesi, array $idHadir, int $idUser): void
    {
        DB::transaction(function () use ($sesi, $idHadir, $idUser) {
            $sesi = SesiAbsensi::lockForUpdate()->findOrFail($sesi->id_sesi);
            if ($sesi->status === 'final') {
                throw new RuntimeException('Sesi sudah final.');
            }

            $periode = Periode::where('status', 'aktif')->firstOrFail();
            $aturan = AturanPoin::where('id_periode', $periode->id_periode)
                ->where('jenis_kegiatan', $sesi->jenis_kegiatan)
                ->where('jenis_poin', 'kehadiran')
                ->where('status', 'aktif')
                ->where(fn ($q) => $q->whereNull('id_program')->orWhere('id_program', $sesi->id_program))
                ->orderByDesc('id_program')
                ->firstOrFail();

            $peserta = Anggota::where('status_anggota', 'aktif')
                ->whereHas('keanggotaans', fn ($q) => $q->where('id_periode', $periode->id_periode)->where('status', 'aktif'))
                ->get();

            foreach ($peserta as $anggota) {
                $hadir = in_array($anggota->id_anggota, $idHadir);
                $absensi = $sesi->absensis()->updateOrCreate(
                    ['id_anggota' => $anggota->id_anggota],
                    ['id_user_pencatat' => $idUser, 'waktu_absensi' => now(), 'status_kehadiran' => $hadir ? 'hadir' : 'tidak_hadir']
                );

                if ($hadir) {
                    Poin::firstOrCreate(
                        ['id_absensi' => $absensi->id_absensi, 'id_aturan_poin' => $aturan->id_aturan_poin],
                        ['id_anggota' => $anggota->id_anggota, 'id_sesi' => $sesi->id_sesi, 'id_user_pencatat' => $idUser,
                         'tanggal' => $sesi->tanggal, 'jumlah_poin' => $aturan->nilai_poin]
                    );
                }
            }

            $sesi->update(['status' => 'final']);

            DB::afterCommit(fn () => $this->auditLog->record('sesi_absensi.finalized', [
                'actor_user_id' => $idUser,
                'sesi_id' => $sesi->id_sesi,
            ]));
        });
    }

    public function tambahPoin(SesiAbsensi $sesi, Anggota $anggota, AturanPoin $aturan, int $idUser, string $keterangan): Poin
    {
        if ($aturan->jenis_poin !== 'tambahan') {
            throw new RuntimeException('Aturan ini bukan poin tambahan.');
        }

        $poin = Poin::firstOrCreate(
            ['id_sesi' => $sesi->id_sesi, 'id_anggota' => $anggota->id_anggota, 'id_aturan_poin' => $aturan->id_aturan_poin],
            ['id_user_pencatat' => $idUser, 'tanggal' => $sesi->tanggal, 'jumlah_poin' => $aturan->nilai_poin, 'keterangan' => $keterangan]
        );

        if ($poin->wasRecentlyCreated) {
            $this->auditLog->record('poin.added', [
                'actor_user_id' => $idUser,
                'poin_id' => $poin->id_poin,
            ]);
        }

        return $poin;
    }
}