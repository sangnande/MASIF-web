<?php

namespace App\Support;

use App\Models\Anggaran;
use App\Models\TransaksiKeuangan;

class AnggaranSummary
{
    public function calculate(?int $tahunAnggaran = null): array
    {
        $anggaranQuery = Anggaran::query()
            ->where('status', 'aktif');

        if ($tahunAnggaran !== null) {
            $anggaranQuery->where('tahun_anggaran', $tahunAnggaran);
        }

        $totalAwal = (int) round(
            (float) (clone $anggaranQuery)->sum('jumlah_anggaran') * 100
        );

        $transaksiQuery = TransaksiKeuangan::query()
            ->where('status', 'valid')
            ->where('jenis_transaksi', 'pengeluaran')
            ->whereNotNull('anggaran_id')
            ->whereHas('anggaran', function ($query) use ($tahunAnggaran): void {
                $query->where('status', 'aktif');

                if ($tahunAnggaran !== null) {
                    $query->where('tahun_anggaran', $tahunAnggaran);
                }
            });

        $realisasi = (int) round((float) $transaksiQuery->sum('jumlah') * 100);

        $sisa = $totalAwal - $realisasi;

        return [
            'total_awal' => (float) ($totalAwal / 100),
            'total_realisasi' => (float) ($realisasi / 100),
            'total_sisa' => (float) ($sisa / 100),
        ];
    }
}
