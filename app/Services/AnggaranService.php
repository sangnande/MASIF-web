<?php

namespace App\Services;

use App\Contracts\AuditLogWriter;
use App\Models\Anggaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AnggaranService
{
    public function delete(Anggaran $anggaran, array $data): void
    {
        if (! isset($data['alasan_penghapusan'])
            || trim((string) $data['alasan_penghapusan']) === '') {
            throw ValidationException::withMessages([
                'alasan_penghapusan' => 'Alasan penghapusan wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($anggaran, $data): void {
            $record = Anggaran::query()
                ->whereKey($anggaran->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($record->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'status' => 'Anggaran harus berstatus aktif untuk dapat dihapus.',
                ]);
            }

            if ($record->transaksiKeuangans()->exists()) {
                throw ValidationException::withMessages([
                    'alasan_penghapusan' => 'Anggaran yang pernah memiliki transaksi tidak dapat dihapus.',
                ]);
            }

            $before = [
                'id' => $record->id,
                'sumber_dana' => $record->sumber_dana,
                'jumlah_anggaran' => $record->jumlah_anggaran,
                'tahun_anggaran' => $record->tahun_anggaran,
                'keterangan' => $record->keterangan,
                'status' => $record->status,
            ];

            $record->delete();

            app(AuditLogWriter::class)->record(
                'anggaran.deleted',
                [
                    'actor_user_id' => auth()->id(),
                    'entity_type' => $record::class,
                    'entity_id' => $record->getKey(),
                    'before' => $before,
                    'after' => [
                        'deleted' => true,
                        'deleted_at' => $record->deleted_at?->toDateTimeString(),
                    ],
                    'context' => [
                        'alasan_penghapusan' => $data['alasan_penghapusan'],
                    ],
                ]
            );
        });
    }
}
