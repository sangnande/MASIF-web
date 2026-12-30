<?php

namespace App\Filament\Resources\Periodes\Pages;

use App\Filament\Resources\Periodes\PeriodeResource;
use App\Models\Periode;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditPeriode extends EditRecord
{
    protected static string $resource = PeriodeResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Periode {
            if (
                ($data['status'] ?? null) === 'aktif'
                && $record->status !== 'aktif'
            ) {
                Periode::query()
                    ->where('status', 'aktif')
                    ->update(['status' => 'nonaktif']);
            }

            $record->update($data);

            return $record->fresh();
        });
    }
}
