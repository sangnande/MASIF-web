<?php

namespace Tests\Feature;

use App\Models\Anggaran;
use App\Models\TransaksiKeuangan;
use App\Support\AnggaranSummary;
use App\Filament\Resources\Anggarans\Pages\ListAnggarans;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AnggaranSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_summary_counts_only_valid_expenses_with_budget(): void
    {
        $anggaranA = Anggaran::create([
            'sumber_dana' => 'Dana Utama Lembaga',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'keterangan' => null,
            'status' => 'aktif',
        ]);

        Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 50000,
            'tahun_anggaran' => 2026,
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
            'tahun_anggaran' => 2026,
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

    public function test_summary_filters_by_year_and_excludes_cancelled_budgets(): void
    {
        Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);
        $budget2027 = Anggaran::create([
            'sumber_dana' => 'Dana Utama Lembaga',
            'jumlah_anggaran' => 80000,
            'tahun_anggaran' => 2027,
            'status' => 'aktif',
        ]);
        Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 70000,
            'tahun_anggaran' => 2027,
            'status' => 'dibatalkan',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $budget2027->id,
            'tanggal_transaksi' => '2026-01-01',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 30000,
            'status' => 'valid',
        ]);

        $all = app(AnggaranSummary::class)->calculate();
        $year2026 = app(AnggaranSummary::class)->calculate(2026);
        $year2027 = app(AnggaranSummary::class)->calculate(2027);

        $this->assertSame(180000.0, $all['total_awal']);
        $this->assertSame(30000.0, $all['total_realisasi']);
        $this->assertSame(100000.0, $year2026['total_awal']);
        $this->assertSame(80000.0, $year2027['total_awal']);
        $this->assertSame(30000.0, $year2027['total_realisasi']);
    }

    public function test_year_realization_uses_budget_year_not_transaction_date(): void
    {
        $budget2026 = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);
        Anggaran::create([
            'sumber_dana' => 'Dana Utama Lembaga',
            'jumlah_anggaran' => 80000,
            'tahun_anggaran' => 2027,
            'status' => 'aktif',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $budget2026->id,
            'tanggal_transaksi' => '2027-12-31',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 25000,
            'status' => 'valid',
        ]);

        $this->assertSame(25000.0, app(AnggaranSummary::class)->calculate(2026)['total_realisasi']);
        $this->assertSame(0.0, app(AnggaranSummary::class)->calculate(2027)['total_realisasi']);
    }

    public function test_canceled_income_and_unbudgeted_expenses_are_excluded(): void
    {
        $budget = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);

        foreach ([['pengeluaran', 'valid', 30000], ['pengeluaran', 'dibatalkan', 40000], ['pemasukan', 'valid', 50000]] as [$type, $status, $amount]) {
            TransaksiKeuangan::create([
                'anggaran_id' => $budget->id,
                'tanggal_transaksi' => '2026-01-01',
                'jenis_transaksi' => $type,
                'jumlah' => $amount,
                'status' => $status,
            ]);
        }

        TransaksiKeuangan::create([
            'anggaran_id' => null,
            'tanggal_transaksi' => '2026-01-01',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 60000,
            'status' => 'valid',
        ]);

        $summary = app(AnggaranSummary::class)->calculate(2026);
        $this->assertSame(30000.0, $summary['total_realisasi']);
        $this->assertSame(70000.0, $summary['total_sisa']);
    }

    public function test_year_is_required_and_within_supported_range(): void
    {
        $rules = [
            'tahun_anggaran' => ['required', 'integer', 'min:2000', 'max:2100'],
        ];

        $this->assertTrue(Validator::make(['tahun_anggaran' => 2026], $rules)->passes());
        $this->assertFalse(Validator::make([], $rules)->passes());
        $this->assertFalse(Validator::make(['tahun_anggaran' => 1999], $rules)->passes());
        $this->assertFalse(Validator::make(['tahun_anggaran' => 2101], $rules)->passes());
    }

    public function test_list_page_passes_selected_year_to_summary_widget(): void
    {
        $page = app(ListAnggarans::class);
        $page->tahunAnggaran = '2027';

        $this->assertSame(
            ['tahunAnggaran' => '2027'],
            $page->getWidgetData()
        );

        $page->tahunAnggaran = null;
        $this->assertSame(
            ['tahunAnggaran' => null],
            $page->getWidgetData()
        );
    }
}
