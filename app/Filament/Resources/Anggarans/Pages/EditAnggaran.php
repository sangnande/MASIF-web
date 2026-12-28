<?php

namespace App\Filament\Resources\Anggarans\Pages;

use App\Contracts\AuditLogWriter;
use App\Filament\Resources\Anggarans\AnggaranResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditAnggaran extends EditRecord
{
    protected static string $resource = AnggaranResource::class;

    protected array $dataBeforeUpdate = [];

    protected function beforeSave(): void
    {
        $this->dataBeforeUpdate = $this->record
            ->only([
                'sumber_dana',
                'jumlah_anggaran',
                'tahun_anggaran',
                'keterangan',
            ]);
    }

    protected function afterSave(): void
    {
        $anggaran = $this->record;

        $before = $this->dataBeforeUpdate;

        $after = $anggaran->only([
            'sumber_dana',
            'jumlah_anggaran',
            'tahun_anggaran',
            'keterangan',
        ]);

        if ($before === $after) {
            return;
        }

        DB::afterCommit(function () use ($anggaran, $before, $after): void {
            app(AuditLogWriter::class)->record('anggaran.updated', [
                'actor_user_id' => auth()->id(),
                'entity_type' => $anggaran::class,
                'entity_id' => $anggaran->getKey(),
                'before' => $before,
                'after' => $after,
            ]);
        });
    }
}