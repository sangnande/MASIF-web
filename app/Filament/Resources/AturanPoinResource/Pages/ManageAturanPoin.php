<?php

namespace App\Filament\Resources\AturanPoinResource\Pages;

use App\Filament\Resources\AturanPoinResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAturanPoin extends ManageRecords
{
    protected static string $resource = AturanPoinResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
