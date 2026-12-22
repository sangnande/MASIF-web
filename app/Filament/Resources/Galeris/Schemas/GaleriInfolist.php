<?php

namespace App\Filament\Resources\Galeris\Schemas;

use App\Models\Galeri;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GaleriInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Galeri')
                    ->schema([
                        ImageEntry::make('foto')
                            ->label('Foto')
                            ->disk('public')
                            ->columnSpanFull(),

                        TextEntry::make('judul')
                            ->label('Judul'),

                        TextEntry::make('link_instagram')
                            ->label('Link Instagram')
                            ->url(fn (Galeri $record): string => $record->link_instagram)
                            ->openUrlInNewTab(),

                        TextEntry::make('tanggal')
                            ->label('Tanggal')
                            ->date('d M Y'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => Galeri::STATUS[$state] ?? $state)
                            ->color(fn (string $state): string => $state === 'terbit' ? 'success' : 'gray'),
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
                            ->visible(fn (Galeri $record): bool => $record->trashed()),
                    ])
                    ->columns(2),
            ]);
    }
}