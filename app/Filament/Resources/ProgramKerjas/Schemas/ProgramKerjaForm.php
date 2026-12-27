<?php

namespace App\Filament\Resources\ProgramKerjas\Schemas;

use App\Models\ProgramKerja;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramKerjaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kegiatan')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Program Kerja')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('jenis_kegiatan')
                            ->label('Jenis Kegiatan')
                            ->options(ProgramKerja::JENIS_KEGIATAN)
                            ->default('umum')
                            ->required()
                            ->columnSpanFull(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull(),
                        DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai')
                            ->required(),
                        DatePicker::make('tanggal_selesai')
                            ->label('Tanggal Selesai')
                            ->required()
                            ->afterOrEqual('tanggal_mulai'),
                    ])
                    ->columns(2),

                Section::make('Status')
                    ->schema([
                        Select::make('status')
                            ->label('Status Kegiatan')
                            ->options(ProgramKerja::STATUS)
                            ->default('direncanakan')
                            ->required(),
                        Select::make('status_proposal')
                            ->label('Status Proposal')
                            ->options(ProgramKerja::STATUS_ADMINISTRASI)
                            ->default('belum_selesai')
                            ->required(),
                        Select::make('status_lpj')
                            ->label('Status LPJ')
                            ->options(ProgramKerja::STATUS_ADMINISTRASI)
                            ->default('belum_selesai')
                            ->required(),
                    ])
                    ->columns(3),

                Section::make('Publikasi')
                    ->schema([
                        Toggle::make('tampil_publik')
                            ->label('Tampilkan di website publik')
                            ->helperText('Terlaksana: tampil di bagian Program Kerja. Direncanakan atau Berjalan: tampil di bagian Agenda.')
                            ->default(false),
                    ]),
            ]);
    }
}
