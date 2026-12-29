<?php

namespace App\Filament\Resources\PoinResource\Pages;

use App\Filament\Resources\PoinResource;
use App\Models\Anggota;
use App\Models\AturanPoin;
use App\Models\SesiAbsensi;
use App\Services\PoinService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePoin extends ManageRecords
{
    protected static string $resource = PoinResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Tambah poin')
            ->using(fn (array $data) => app(PoinService::class)->tambahPoin(
                SesiAbsensi::findOrFail($data['id_sesi']), Anggota::findOrFail($data['id_anggota']),
                AturanPoin::findOrFail($data['id_aturan_poin']), auth()->id(), $data['keterangan'],
            ))];
    }
}
