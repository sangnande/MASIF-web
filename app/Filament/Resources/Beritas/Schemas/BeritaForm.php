<?php

namespace App\Filament\Resources\Beritas\Schemas;

use App\Models\Berita;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Isi Berita')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('ringkasan')
                            ->label('Ringkasan')
                            ->helperText('Kalimat singkat yang tampil di kartu berita.')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                                             FileUpload::make('foto')
                            ->label('Foto')
                            ->helperText('Foto dari postingan Instagram. JPG, PNG, atau WebP, maksimal 2 MB.')
                            ->image()
                            ->disk('public')
                            ->directory('berita')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->columnSpanFull(),

                        TextInput::make('link_instagram')
                            ->label('Link Instagram')
                            ->helperText('Alamat postingan, contoh: https://www.instagram.com/p/xxxx/')
                            ->url()
                            ->regex('/^https?:\/\/(www\.)?instagram\.com\//i')
                            ->validationMessages([
                                'regex' => 'Link harus berasal dari instagram.com.',
                            ])
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Textarea::make('isi')
                            ->label('Isi Berita (opsional)')
                            ->helperText('Boleh dikosongkan. Pisahkan paragraf dengan satu baris kosong.')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),

                Section::make('Publikasi')
                    ->schema([
                        DatePicker::make('tanggal_terbit')
                            ->label('Tanggal Terbit')
                            ->required()
                            ->default(now()),

                        Select::make('status')
                            ->label('Status')
                            ->options(Berita::STATUS)
                            ->default('draft')
                            ->required()
                            ->helperText('Hanya berita berstatus Terbit yang tampil di halaman publik.'),
                    ])
                    ->columns(2),
            ]);
    }
}