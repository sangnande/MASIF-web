<?php

namespace App\Filament\Resources\TransaksiKeuangans\Pages;

use App\Contracts\AuditLogWriter;
use App\Filament\Resources\TransaksiKeuangans\TransaksiKeuanganResource;
use App\Models\Anggaran;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateTransaksiKeuangan extends CreateRecord
{
    protected static string $resource = TransaksiKeuanganResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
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

        $data['recorded_by'] = auth()->id();
        $data['status'] = 'valid';

        return $data;
    }

    protected function afterCreate(): void
    {
        $transaksi = $this->record;

        DB::afterCommit(function () use ($transaksi): void {
            app(AuditLogWriter::class)->record('transaksi.created', [
                'actor_user_id' => auth()->id(),
                'entity_type' => $transaksi::class,
                'entity_id' => $transaksi->getKey(),
                'after' => [
                    'anggaran_id' => $transaksi->anggaran_id,
                    'tanggal_transaksi' => $transaksi->tanggal_transaksi?->toDateString(),
                    'jenis_transaksi' => $transaksi->jenis_transaksi,
                    'jumlah' => $transaksi->jumlah,
                    'deskripsi' => $transaksi->deskripsi,
                    'status' => $transaksi->status,
                ],
            ]);
        });
    }
}
