<?php

namespace App\Filament\Resources\IuranKas\Pages;

use App\Filament\Resources\IuranKas\IuranKasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListIuranKas extends ListRecords
{
    protected static string $resource = IuranKasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
