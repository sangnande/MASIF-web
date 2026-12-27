<?php

namespace App\Filament\Resources\ProgramKerjas\Pages;

use App\Filament\Resources\ProgramKerjas\ProgramKerjaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgramKerja extends CreateRecord
{
    protected static string $resource = ProgramKerjaResource::class;

    /**
     * Mengisi created_by dan updated_by otomatis dengan pengguna yang sedang login.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
