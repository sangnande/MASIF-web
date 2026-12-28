<?php

namespace App\Filament\Resources\Beritas\Tables;

use App\Models\Berita;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BeritasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                TextColumn::make('ringkasan')
                    ->label('Ringkasan')
                    ->limit(60)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('tanggal_terbit')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Berita::STATUS[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'terbit' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('pembuat.name')
                    ->label('Dibuat oleh')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tanggal_terbit', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Berita::STATUS),

                TrashedFilter::make()
                    ->label('Arsip')
                    ->placeholder('Tanpa arsip')
                    ->trueLabel('Dengan arsip')
                    ->falseLabel('Hanya arsip'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()->label('Arsipkan'),
                RestoreAction::make()->label('Pulihkan'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Arsipkan'),
                    RestoreBulkAction::make()->label('Pulihkan'),
                ]),
            ]);
    }
}
