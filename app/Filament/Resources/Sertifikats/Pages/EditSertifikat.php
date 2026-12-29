<?php

namespace App\Filament\Resources\Sertifikats\Pages;

use App\Filament\Resources\Sertifikats\SertifikatResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSertifikat extends EditRecord
{
    protected static string $resource = SertifikatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Arsipkan')
                ->modalHeading('Arsipkan sertifikat')
                ->modalDescription('Sertifikat tidak tampil di halaman publik, tetapi masih bisa dipulihkan.')
                ->modalSubmitActionLabel('Ya, arsipkan')
                ->successNotificationTitle('Sertifikat diarsipkan'),
            RestoreAction::make()->label('Pulihkan'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();

        return $data;
    }
}
