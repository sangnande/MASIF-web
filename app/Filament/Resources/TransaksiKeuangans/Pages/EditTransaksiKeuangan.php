<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Contracts\AuditLogWriter;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\Anggaran;
use App\Models\IuranKasPembayaran;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditTransaksiKeuangan extends EditRecord
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected array $dataBeforeUpdate = [];

    protected function beforeFill(): void
    {
        $this->pastikanBukanPembayaranIuran();
    }

    protected function beforeSave(): void
    {
        $this->pastikanBukanPembayaranIuran();

        $this->dataBeforeUpdate = $this->record->only([
            'anggaran_id',
            'tanggal_transaksi',
            'jenis_transaksi',
            'jumlah',
            'deskripsi',
        ]);
    }

    protected function pastikanBukanPembayaranIuran(): void
    {
        $merupakanPembayaranIuran = IuranKasPembayaran::query()
            ->where('transaksi_keuangan_id', $this->record->getKey())
            ->exists();

        if ($merupakanPembayaranIuran) {
            abort(
                403,
                'Transaksi pembayaran Iuran Kas tidak dapat diedit secara langsung.'
            );
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $anggaranId = $data['anggaran_id'] ?? null;

        if ($anggaranId !== null) {
            $anggaran = Anggaran::query()
                ->whereKey($anggaranId)
                ->first();

            if (! $anggaran || $anggaran->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'anggaran_id' => 'Anggaran tidak tersedia atau sudah dibatalkan.',
                ]);
            }
        }

        unset($data['recorded_by'], $data['status']);

        return $data;
    }

    protected function afterSave(): void
    {
        $transaksi = $this->record;

        $before = $this->dataBeforeUpdate;

        $after = $transaksi->only([
            'anggaran_id',
            'tanggal_transaksi',
            'jenis_transaksi',
            'jumlah',
            'deskripsi',
        ]);

        if ($before === $after) {
            return;
        }

        DB::afterCommit(function () use ($transaksi, $before, $after): void {
            app(AuditLogWriter::class)->record('transaksi.updated', [
                'actor_user_id' => auth()->id(),
                'entity_type' => $transaksi::class,
                'entity_id' => $transaksi->getKey(),
                'before' => $before,
                'after' => $after,
            ]);
        });
    }
}