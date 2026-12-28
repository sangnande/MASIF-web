<?php

namespace App\Filament\Resources\Anggarans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AnggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->options([
                        'Dana Utama Lembaga' => 'Dana Utama Lembaga',
                        'Dana Kas' => 'Dana Kas',
                    ])
                    ->required()
                    ->native(false),

                TextInput::make('jumlah_anggaran')
                    ->label('Jumlah Anggaran')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0.01)
                    ->required(),

                TextInput::make('tahun_anggaran')
                    ->label('Tahun Anggaran')
                    ->numeric()
                    ->integer()
                    ->minValue(2000)
                    ->maxValue(2100)
                    ->default(now()->year)
                    ->required(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
