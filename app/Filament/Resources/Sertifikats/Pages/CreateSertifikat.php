<?php

namespace App\Filament\Resources\Sertifikats\Pages;

use App\Filament\Resources\Sertifikats\SertifikatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSertifikat extends CreateRecord
{
    protected static string $resource = SertifikatResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
