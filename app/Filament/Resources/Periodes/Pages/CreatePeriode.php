<?php

namespace App\Filament\Resources\Periodes\Pages;

use App\Filament\Resources\Periodes\PeriodeResource;
use App\Models\Periode;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreatePeriode extends CreateRecord
{
    protected static string $resource = PeriodeResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Periode {
            if (($data['status'] ?? null) === 'aktif') {
                Periode::query()
                    ->where('status', 'aktif')
                    ->update(['status' => 'nonaktif']);
            }

            return Periode::query()->create($data);
        });
    }
}
