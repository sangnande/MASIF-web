<?php

namespace App\Filament\Resources\Anggarans\Pages;

use App\Contracts\AuditLogWriter;
use App\Filament\Resources\Anggarans\AnggaranResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateAnggaran extends CreateRecord
{
    protected static string $resource = AnggaranResource::class;

    protected function afterCreate(): void
    {
        $anggaran = $this->record;

        DB::afterCommit(function () use ($anggaran): void {
            app(AuditLogWriter::class)->record('anggaran.created', [
                'actor_user_id' => auth()->id(),
                'entity_type' => $anggaran::class,
                'entity_id' => $anggaran->getKey(),
                'after' => [
                    'sumber_dana' => $anggaran->sumber_dana,
                    'jumlah_anggaran' => $anggaran->jumlah_anggaran,
                    'tahun_anggaran' => $anggaran->tahun_anggaran,
                    'keterangan' => $anggaran->keterangan,
                ],
            ]);
        });
    }
}