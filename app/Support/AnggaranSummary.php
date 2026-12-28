<?php

namespace App\Support;

use App\Models\Anggaran;
use App\Models\TransaksiKeuangan;

class AnggaranSummary
{
    public function calculate(): array
    {
        $totalAwal = (int) round(
            (float) Anggaran::query()->sum('jumlah_anggaran') * 100
        );

        $realisasi = (int) round(
            (float) TransaksiKeuangan::query()
                ->where('status', 'valid')
                ->where('jenis_transaksi', 'pengeluaran')
                ->whereNotNull('anggaran_id')
                ->sum('jumlah') * 100
        );

        $sisa = $totalAwal - $realisasi;

        return [
            'total_awal' => (float) ($totalAwal / 100),
            'total_realisasi' => (float) ($realisasi / 100),
            'total_sisa' => (float) ($sisa / 100),
        ];
    }
}
