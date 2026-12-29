<?php

namespace App\Filament\Resources\IuranKas\Pages;

use App\Filament\Resources\IuranKas\IuranKasResource;
use Filament\Resources\Pages\EditRecord;

class EditIuranKas extends EditRecord
{
    protected static string $resource = IuranKasResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}