<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\IuranKas;
use App\Models\IuranKasPembayaran;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\IuranKasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class IuranKasIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_iuran_payment_creates_general_income_and_supports_partial_full_and_idempotent_requests(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $iuran = IuranKas::create([
            'user_id' => $user->id,
            'bulan' => 1,
            'tahun' => 2026,
            'jumlah_tagihan' => 100000,
            'total_dibayar' => 0,
            'status' => 'belum_bayar',
            'created_by' => $user->id,
        ]);

        $key = '11111111-1111-4111-8111-111111111111';
        $payment = app(IuranKasService::class)->catatPembayaran($iuran, [
            'idempotency_key' => $key,
            'tanggal_pembayaran' => '2026-01-10',
            'jumlah_bayar' => 40000,
        ]);

        $this->assertSame('sebagian', $iuran->fresh()->status);
        $this->assertSame('40000.00', $iuran->fresh()->total_dibayar);

        $transaction = $payment->transaksiKeuangan;
        $this->assertSame('pemasukan', $transaction->jenis_transaksi);
        $this->assertNull($transaction->anggaran_id);
        $this->assertSame('valid', $transaction->status);
        $this->assertSame('40000.00', $transaction->jumlah);
        $this->assertSame('2026-01-10', $transaction->tanggal_transaksi->toDateString());

        $repeat = app(IuranKasService::class)->catatPembayaran($iuran, [
            'idempotency_key' => $key,
            'tanggal_pembayaran' => '2026-01-10',
            'jumlah_bayar' => 40000,
        ]);

        $this->assertSame($payment->id, $repeat->id);
        $this->assertSame(1, IuranKasPembayaran::count());
        $this->assertSame(1, TransaksiKeuangan::count());

        $full = app(IuranKasService::class)->catatPembayaran($iuran, [
            'idempotency_key' => '22222222-2222-4222-8222-222222222222',
            'tanggal_pembayaran' => '2026-01-11',
            'jumlah_bayar' => 60000,
        ]);

        $this->assertSame('lunas', $iuran->fresh()->status);
        $this->assertSame('100000.00', $iuran->fresh()->total_dibayar);
        $this->assertSame(2, IuranKasPembayaran::count());
        $this->assertSame(2, TransaksiKeuangan::count());
        $this->assertNull($full->transaksiKeuangan->anggaran_id);

        $this->assertTrue(AuditLog::where('action', 'iuran.pembayaran.dicatat')->exists());
    }

    public function test_payment_cannot_exceed_remaining_charge(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $iuran = IuranKas::create([
            'user_id' => $user->id,
            'bulan' => 2,
            'tahun' => 2026,
            'jumlah_tagihan' => 50000,
            'total_dibayar' => 40000,
            'status' => 'sebagian',
            'created_by' => $user->id,
        ]);

        try {
            app(IuranKasService::class)->catatPembayaran($iuran, [
                'idempotency_key' => '33333333-3333-4333-8333-333333333333',
                'tanggal_pembayaran' => '2026-02-10',
                'jumlah_bayar' => 20000,
            ]);
            $this->fail('Payment exceeding remaining charge should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('jumlah_bayar', $exception->errors());
        }

        $this->assertSame(0, IuranKasPembayaran::count());
        $this->assertSame(0, TransaksiKeuangan::count());
    }

    public function test_cancelling_payment_transaction_recalculates_iuran_totals(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $iuran = IuranKas::create([
            'user_id' => $user->id,
            'bulan' => 3,
            'tahun' => 2026,
            'jumlah_tagihan' => 100000,
            'total_dibayar' => 0,
            'status' => 'belum_bayar',
            'created_by' => $user->id,
        ]);

        app(IuranKasService::class)->catatPembayaran($iuran, [
            'idempotency_key' => '44444444-4444-4444-8444-444444444444',
            'tanggal_pembayaran' => '2026-03-10',
            'jumlah_bayar' => 40000,
        ]);

        $second = app(IuranKasService::class)->catatPembayaran($iuran, [
            'idempotency_key' => '55555555-5555-4555-8555-555555555555',
            'tanggal_pembayaran' => '2026-03-11',
            'jumlah_bayar' => 60000,
        ]);

        $this->assertSame('lunas', $iuran->fresh()->status);

        $second->transaksiKeuangan->update([
            'status' => 'dibatalkan',
        ]);

        app(IuranKasService::class)->sinkronkanStatusPembayaran($iuran);

        $this->assertSame('40000.00', $iuran->fresh()->total_dibayar);
        $this->assertSame('sebagian', $iuran->fresh()->status);
        $this->assertSame(1, IuranKasPembayaran::query()
            ->whereHas('transaksiKeuangan', fn ($query) => $query->where('status', 'valid'))
            ->count());
    }
}
