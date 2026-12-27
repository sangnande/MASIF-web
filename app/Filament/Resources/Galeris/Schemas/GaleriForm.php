<?php

namespace App\Filament\Resources\Galeris\Schemas;

use App\Models\Galeri;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Galeri')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul')
                            ->helperText('Keterangan singkat gambar.')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        FileUpload::make('foto')
                            ->label('Foto')
                            ->helperText('JPG, PNG, atau WebP, maksimal 2 MB.')
                            ->image()
                            ->disk('public')
                            ->directory('galeri')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('link_instagram')
                            ->label('Link Instagram')
                            ->helperText('Alamat postingan, contoh: https://www.instagram.com/p/xxxx/')
                            ->url()
                            ->regex('/^https?:\/\/(www\.)?instagram\.com\//i')
                            ->validationMessages([
                                'regex' => 'Link harus berasal dari instagram.com.',
                            ])
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),

                        Select::make('status')
                            ->label('Status')
                            ->options(Galeri::STATUS)
                            ->default('draft')
                            ->required()
                            ->helperText('Hanya yang berstatus Terbit tampil di halaman publik.'),
                    ])
                    ->columns(2),
            ]);
    }
}
