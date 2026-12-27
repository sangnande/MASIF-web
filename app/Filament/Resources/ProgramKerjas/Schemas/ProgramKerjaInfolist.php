<?php

namespace App\Filament\Resources\ProgramKerjas\Schemas;

use App\Models\ProgramKerja;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgramKerjaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kegiatan')
                    ->schema([
                        TextEntry::make('nama')
                            ->label('Nama Program Kerja')
                            ->columnSpanFull(),
                        TextEntry::make('jenis_kegiatan')
                            ->label('Jenis Kegiatan')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ProgramKerja::JENIS_KEGIATAN[$state] ?? $state)
                            ->color(fn (string $state): string => $state === 'internal' ? 'warning' : 'info')
                            ->columnSpanFull(),
                        TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('tanggal_mulai')
                            ->label('Tanggal Mulai')
                            ->date('d M Y'),
                        TextEntry::make('tanggal_selesai')
                            ->label('Tanggal Selesai')
                            ->date('d M Y'),
                    ])
                    ->columns(2),

                Section::make('Status')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Status Kegiatan')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS[$state] ?? $state)
                            ->color(fn (string $state): string => match ($state) {
                                'berjalan' => 'info',
                                'terlaksana' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('status_proposal')
                            ->label('Status Proposal')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS_ADMINISTRASI[$state] ?? $state)
                            ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),
                        TextEntry::make('status_lpj')
                            ->label('Status LPJ')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS_ADMINISTRASI[$state] ?? $state)
                            ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),
                        IconEntry::make('tampil_publik')
                            ->label('Tampil di website publik')
                            ->boolean(),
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
                            ->visible(fn (ProgramKerja $record): bool => $record->trashed()),
                    ])
                    ->columns(2),
            ]);
    }
}
