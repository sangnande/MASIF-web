<?php

namespace Tests\Feature;

use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\AnggaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AnggaranDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_unused_budget_can_be_soft_deleted_with_reason_and_audit(): void
    {
        $actor = User::factory()->create();
        $this->actingAs($actor);

        $anggaran = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);

        app(AnggaranService::class)->delete($anggaran, [
            'alasan_penghapusan' => 'Anggaran tidak digunakan.',
        ]);

        $this->assertSoftDeleted('anggarans', ['id' => $anggaran->id]);
        $this->assertFalse(Anggaran::whereKey($anggaran->id)->exists());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'anggaran.deleted',
            'entity_id' => $anggaran->id,
        ]);
    }

    public function test_delete_reason_is_required(): void
    {
        $anggaran = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);

        try {
            app(AnggaranService::class)->delete($anggaran, []);
            $this->fail('Delete without reason should fail.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('alasan_penghapusan', $exception->errors());
        }

        $this->assertFalse($anggaran->trashed());
    }

    public function test_budget_with_any_transaction_cannot_be_deleted_even_cancelled(): void
    {
        $anggaran = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'aktif',
        ]);

        TransaksiKeuangan::create([
            'anggaran_id' => $anggaran->id,
            'tanggal_transaksi' => '2026-01-01',
            'jenis_transaksi' => 'pengeluaran',
            'jumlah' => 10000,
            'status' => 'dibatalkan',
        ]);

        try {
            app(AnggaranService::class)->delete($anggaran, [
                'alasan_penghapusan' => 'Percobaan hapus.',
            ]);
            $this->fail('Budget with transaction history should not be deleted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('alasan_penghapusan', $exception->errors());
        }

        $this->assertFalse($anggaran->fresh()?->trashed());
    }

    public function test_cancelled_budget_cannot_be_deleted(): void
    {
        $anggaran = Anggaran::create([
            'sumber_dana' => 'Dana Kas',
            'jumlah_anggaran' => 100000,
            'tahun_anggaran' => 2026,
            'status' => 'dibatalkan',
        ]);

        try {
            app(AnggaranService::class)->delete($anggaran, [
                'alasan_penghapusan' => 'Percobaan hapus anggaran dibatalkan.',
            ]);
            $this->fail('Cancelled budget should not be deleted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $this->assertFalse($anggaran->fresh()?->trashed());
    }
}
