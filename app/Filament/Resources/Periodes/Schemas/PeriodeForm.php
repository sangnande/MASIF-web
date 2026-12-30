<?php

namespace App\Filament\Resources\Periodes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PeriodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_periode')
                ->label('Nama Periode / Masa Bakti')
                ->placeholder('Contoh: 2026/2027')
                ->required()
                ->unique(ignoreRecord: true),

            DatePicker::make('tanggal_mulai')
                ->label('Tanggal Mulai Masa Bakti')
                ->required(),

            DatePicker::make('tanggal_selesai')
                ->label('Tanggal Selesai Masa Bakti')
                ->required()
                ->afterOrEqual('tanggal_mulai'),

            Select::make('status')
                ->label('Status')
                ->options([
                    'aktif' => 'Aktif',
                    'nonaktif' => 'Nonaktif',
                ])
                ->default('nonaktif')
                ->required()
                ->helperText(
                    'Hanya satu periode aktif. Jika memilih Aktif, periode aktif lama akan otomatis dinonaktifkan.'
                ),
        ]);
    }
}
