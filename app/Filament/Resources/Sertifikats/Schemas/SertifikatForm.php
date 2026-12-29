<?php

namespace App\Filament\Resources\Sertifikats\Schemas;

use App\Models\Sertifikat;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SertifikatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_kegiatan')
                    ->label('Nama Proker / Kegiatan')
                    ->required()
                    ->maxLength(255)
                    ->unique(),

                TextInput::make('link_drive')
                    ->label('Link Folder Google Drive')
                    ->required()
                    ->url()
                    ->startsWith('https://drive.google.com/')
                    ->maxLength(500),

                Select::make('status')
                    ->label('Status')
                    ->options(Sertifikat::STATUS)
                    ->default(Sertifikat::STATUS_DRAFT)
                    ->required(),
            ]);
    }
}
