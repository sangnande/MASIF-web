<?php

namespace App\Services;

use App\Contracts\AuditLogWriter;
use App\Models\{Absensi, Anggota, AturanPoin, Periode, Poin, SesiAbsensi};
use Illuminate\Support\Collection;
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

            if ($sesi->id_periode === null) {
                throw new RuntimeException('Sesi belum memiliki periode.');
            }

            $periode = Periode::query()->findOrFail($sesi->id_periode);
            $aturan = $this->aturanKehadiran($sesi);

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
                    $keterangan = $aturan->keterangan ?: "Kehadiran: {$sesi->nama_sesi}";

                    Poin::firstOrCreate(
                        ['id_absensi' => $absensi->id_absensi, 'id_aturan_poin' => $aturan->id_aturan_poin],
                        [
                            'id_anggota' => $anggota->id_anggota,
                            'id_sesi' => $sesi->id_sesi,
                            'id_user_pencatat' => $idUser,
                            'tanggal' => $sesi->tanggal,
                            'jumlah_poin' => $aturan->nilai_poin,
                            'keterangan' => $keterangan,
                        ]
                    );
                }
            }

            $sesi->update(['status' => 'final']);

            DB::afterCommit(fn () => $this->auditLog->record('sesi_absensi.finalized', [
                'actor_user_id' => $idUser,
                'entity_type' => SesiAbsensi::class, 'entity_id' => $sesi->id_sesi,
            ]));
        });
    }

    public function koreksiAbsensi(Absensi $absensi, bool $hadir, int $idUser): void
    {
        DB::transaction(function () use ($absensi, $hadir, $idUser) {
            $absensi = Absensi::lockForUpdate()->findOrFail($absensi->id_absensi);
            $sesi = $absensi->sesi;
            if ($sesi->status !== 'final') {
                throw new RuntimeException('Koreksi hanya untuk sesi final.');
            }

            $lama = $absensi->status_kehadiran;
            $baru = $hadir ? 'hadir' : 'tidak_hadir';
            if ($lama === $baru) {
                return;
            }

            $absensi->update(['status_kehadiran' => $baru, 'id_user_pencatat' => $idUser]);

            // Poin tidak dihapus agar riwayatnya tetap ada
            $poin = Poin::where('id_absensi', $absensi->id_absensi)->first();
            $aturan = $poin ? AturanPoin::findOrFail($poin->id_aturan_poin) : ($hadir ? $this->aturanKehadiran($sesi) : null);

            if ($aturan) {
                Poin::updateOrCreate(
                    ['id_absensi' => $absensi->id_absensi, 'id_aturan_poin' => $aturan->id_aturan_poin],
                    ['id_anggota' => $absensi->id_anggota, 'id_sesi' => $sesi->id_sesi, 'id_user_pencatat' => $idUser,
                     'tanggal' => $sesi->tanggal, 'jumlah_poin' => $hadir ? $aturan->nilai_poin : 0,
                     'keterangan' => 'Koreksi absensi']
                );
            }

            DB::afterCommit(fn () => $this->auditLog->record('absensi.corrected', [
                'actor_user_id' => $idUser,
                'entity_type' => Absensi::class, 'entity_id' => $absensi->id_absensi,
                'before' => ['status_kehadiran' => $lama],
                'after' => ['status_kehadiran' => $baru],
            ]));
        });
    }

    public function tambahPoin(SesiAbsensi $sesi, Anggota $anggota, AturanPoin $aturan, int $idUser, string $keterangan): Poin
    {
        if ($aturan->jenis_poin !== 'tambahan' || $aturan->status === 'nonaktif') {
            throw new RuntimeException('Aturan poin tambahan tidak valid.');
        }

        $terdaftar = $anggota->keanggotaans()
            ->where('id_periode', $aturan->id_periode)->where('status', 'aktif')->exists();
        if ($anggota->status_anggota === 'nonaktif' || ! $terdaftar) {
            throw new RuntimeException('Anggota tidak aktif pada periode ini.');
        }

        $poin = Poin::firstOrCreate(
            ['id_sesi' => $sesi->id_sesi, 'id_anggota' => $anggota->id_anggota, 'id_aturan_poin' => $aturan->id_aturan_poin],
            ['id_user_pencatat' => $idUser, 'tanggal' => $sesi->tanggal, 'jumlah_poin' => $aturan->nilai_poin, 'keterangan' => $keterangan]
        );

        if ($poin->wasRecentlyCreated) {
            $this->auditLog->record('poin.added', ['actor_user_id' => $idUser, 'entity_type' => Poin::class, 'entity_id' => $poin->id_poin]);
        }

        return $poin;
    }

    /** Tanpa id periode = peringkat keseluruhan */
    public function peringkat(?int $idPeriode = null): Collection
    {
        return Anggota::query()
            ->when($idPeriode, fn ($q) => $q->whereHas('keanggotaans', fn ($k) => $k->where('id_periode', $idPeriode)))
            ->withSum(['poins as total_poin' => fn ($q) => $q->when($idPeriode, fn ($p) => $p->whereIn(
                'id_aturan_poin',
                AturanPoin::where('id_periode', $idPeriode)->select('id_aturan_poin')
            ))], 'jumlah_poin')
            ->orderByDesc('total_poin')
            ->orderBy('nama')
            ->get();
    }

    /** Rekap jumlah hadir & tidak hadir per anggota (opsional per periode via rentang tanggal) */
    public function rekapKehadiran(?int $idPeriode = null): Collection
    {
        $periode = $idPeriode ? Periode::findOrFail($idPeriode) : null;

        return Anggota::query()
            ->withCount([
                'absensis as total_hadir' => fn ($q) => $q
                    ->where('status_kehadiran', 'hadir')
                    ->when($periode, fn ($sub) => $sub->whereHas('sesi', fn ($s) => $s
                        ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
                        ->whereDate('tanggal', '<=', $periode->tanggal_selesai))),
                'absensis as total_tidak_hadir' => fn ($q) => $q
                    ->where('status_kehadiran', 'tidak_hadir')
                    ->when($periode, fn ($sub) => $sub->whereHas('sesi', fn ($s) => $s
                        ->whereDate('tanggal', '>=', $periode->tanggal_mulai)
                        ->whereDate('tanggal', '<=', $periode->tanggal_selesai))),
            ])
            ->orderBy('nama')
            ->get();
    }

    private function aturanKehadiran(SesiAbsensi $sesi): AturanPoin
    {
        if ($sesi->id_periode === null) {
            throw new RuntimeException('Sesi belum memiliki periode.');
        }

        $periode = Periode::query()->findOrFail($sesi->id_periode);

        return AturanPoin::where('id_periode', $periode->id_periode)
            ->where('jenis_kegiatan', $sesi->jenis_kegiatan)
            ->where('jenis_poin', 'kehadiran')
            ->where('status', 'aktif')
            ->where(fn ($q) => $q->whereNull('id_program')->orWhere('id_program', $sesi->id_program))
            ->orderByDesc('id_program')
            ->firstOrFail();
    }
}