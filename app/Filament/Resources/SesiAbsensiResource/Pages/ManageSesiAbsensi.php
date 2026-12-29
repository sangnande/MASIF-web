<?php

namespace App\Filament\Resources\SesiAbsensiResource\Pages;

use App\Filament\Resources\SesiAbsensiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageSesiAbsensi extends ManageRecords
{
    protected static string $resource = SesiAbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->mutateDataUsing(fn (array $data) => $data + ['id_user_pembuat' => auth()->id(), 'status' => 'draf'])];
    }
}
