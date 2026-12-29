<?php

namespace App\Filament\Resources\Sertifikats\Tables;

use App\Models\Sertifikat;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SertifikatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kegiatan')
                    ->label('Nama Proker / Kegiatan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Sertifikat::STATUS[$state] ?? $state)
                    ->color(fn (string $state): string => $state === Sertifikat::STATUS_TERBIT ? 'success' : 'gray'),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('Arsip')
                    ->placeholder('Tanpa data arsip')
                    ->trueLabel('Dengan data arsip')
                    ->falseLabel('Hanya data arsip'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()
                    ->label('Arsipkan')
                    ->modalHeading('Arsipkan sertifikat')
                    ->modalDescription('Sertifikat tidak tampil di halaman publik, tetapi masih bisa dipulihkan.')
                    ->modalSubmitActionLabel('Ya, arsipkan')
                    ->successNotificationTitle('Sertifikat diarsipkan'),
                RestoreAction::make()->label('Pulihkan'),
            ]);
    }
}
