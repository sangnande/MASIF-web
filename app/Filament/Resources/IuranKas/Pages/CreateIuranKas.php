<?php

namespace App\Filament\Resources\IuranKas\Pages;

use App\Filament\Resources\IuranKas\IuranKasResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateIuranKas extends CreateRecord
{
    protected static string $resource = IuranKasResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['total_dibayar'] = 0;
        $data['status'] = 'belum_bayar';

        return $data;
    }
}