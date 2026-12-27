<?php

namespace App\Filament\Resources\Beritas\Schemas;

use App\Models\Berita;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BeritaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Isi Berita')
                    ->schema([
                        TextEntry::make('judul')
                            ->label('Judul')
                            ->columnSpanFull(),

                        TextEntry::make('ringkasan')
                            ->label('Ringkasan')
                            ->columnSpanFull(),

                        TextEntry::make('isi')
                            ->label('Isi Berita')
                            ->columnSpanFull(),
                    ]),

                Section::make('Publikasi')
                    ->schema([
                        TextEntry::make('tanggal_terbit')
                            ->label('Tanggal Terbit')
                            ->date('d M Y'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Berita::STATUS[$state] ?? $state)
                            ->color(fn (string $state): string => match ($state) {
                                'terbit' => 'success',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Section::make('Riwayat Data')
                    ->schema([
                        TextEntry::make('pembuat.name')
                            ->label('Dibuat oleh')
                            ->placeholder('-'),

                        TextEntry::make('created_at')
                            ->label('Dibuat pada')
                            ->dateTime('d M Y H:i'),

                        TextEntry::make('pengubah.name')
                            ->label('Terakhir diubah oleh')
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label('Terakhir diubah pada')
                            ->dateTime('d M Y H:i'),

                        TextEntry::make('deleted_at')
                            ->label('Diarsipkan pada')
                            ->dateTime('d M Y H:i')
                            ->visible(fn (Berita $record): bool => $record->trashed()),
                    ])
                    ->columns(2),
            ]);
    }
}
