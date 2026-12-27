<?php

namespace App\Filament\Resources\ProgramKerjas\Tables;

use App\Models\ProgramKerja;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProgramKerjasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal_mulai', 'desc')
            ->columns([
                TextColumn::make('nama')
                    ->label('Program Kerja')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('jenis_kegiatan')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::JENIS_KEGIATAN[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'internal' ? 'warning' : 'info')
                    ->sortable(),
                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(60)
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('tanggal_selesai')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'berjalan' => 'info',
                        'terlaksana' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('status_proposal')
                    ->label('Proposal')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS_ADMINISTRASI[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),
                TextColumn::make('status_lpj')
                    ->label('LPJ')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS_ADMINISTRASI[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'selesai' ? 'success' : 'warning'),
                IconColumn::make('tampil_publik')
                    ->label('Publik')
                    ->boolean(),
                TextColumn::make('pembuat.name')
                    ->label('Dibuat oleh')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('jenis_kegiatan')
                    ->label('Jenis Kegiatan')
                    ->options(ProgramKerja::JENIS_KEGIATAN),
                SelectFilter::make('status')
                    ->label('Status Kegiatan')
                    ->options(ProgramKerja::STATUS),
                SelectFilter::make('status_proposal')
                    ->label('Status Proposal')
                    ->options(ProgramKerja::STATUS_ADMINISTRASI),
                SelectFilter::make('status_lpj')
                    ->label('Status LPJ')
                    ->options(ProgramKerja::STATUS_ADMINISTRASI),
                TernaryFilter::make('tampil_publik')
                    ->label('Tampil di website publik')
                    ->placeholder('Semua')
                    ->trueLabel('Tampil di publik')
                    ->falseLabel('Tidak tampil di publik'),
                TrashedFilter::make()
                    ->label('Arsip')
                    ->placeholder('Tanpa arsip')
                    ->trueLabel('Dengan arsip')
                    ->falseLabel('Hanya arsip'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->label('Arsipkan'),
                RestoreAction::make()
                    ->label('Pulihkan'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Arsipkan'),
                    RestoreBulkAction::make()
                        ->label('Pulihkan'),
                ]),
            ])
            ->emptyStateHeading('Belum ada program kerja');
    }
}
