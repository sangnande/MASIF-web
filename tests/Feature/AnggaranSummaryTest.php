<?php

namespace Tests\Feature;

use App\Models\Anggaran;
use App\Models\TransaksiKeuangan;
use App\Support\AnggaranSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggaranSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_counts_only_valid_expenses_with_budget(): void
    {
        $anggaranA = Anggaran::create([
            'sumber_dana' => 'Dana Utama Lembaga',
            'jumlah_anggaran' => 100000,
            'keterangan' => null,
            'status' => 'aktif',
        ]);

        Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 50000,
            'keterangan' => null,
            'status' => 'aktif',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $anggaranA->id,
            'tanggal_transaksi' => '2026-12-28',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 20000,
            'status' => 'valid',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $anggaranA->id,
            'tanggal_transaksi' => '2026-12-28',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 10000,
            'status' => 'dibatalkan',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => null,
            'tanggal_transaksi' => '2026-12-28',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 30000,
            'status' => 'valid',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $anggaranA->id,
            'tanggal_transaksi' => '2026-12-28',
            'jenis_transaksi' => 'pemasukan',
            'jumlah' => 40000,
            'status' => 'valid',
        ]);

        $summary = app(AnggaranSummary::class)->calculate();

        $this->assertSame(150000.0, $summary['total_awal']);
        $this->assertSame(20000.0, $summary['total_realisasi']);
        $this->assertSame(130000.0, $summary['total_sisa']);
    }

    public function test_summary_can_be_negative_when_realization_exceeds_budget(): void
    {
        $anggaran = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 10000,
            'keterangan' => null,
            'status' => 'aktif',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $anggaran->id,
            'tanggal_transaksi' => '2026-12-28',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 15000,
            'status' => 'valid',
        ]);

        $summary = app(AnggaranSummary::class)->calculate();

        $this->assertSame(-5000.0, $summary['total_sisa']);
    }
}
