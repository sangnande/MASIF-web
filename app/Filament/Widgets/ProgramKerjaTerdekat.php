<?php

namespace App\Filament\Widgets;

use App\Models\ProgramKerja;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProgramKerjaTerdekat extends TableWidget
{
    // Tidak muncul otomatis di dashboard utama; hanya dipasang di Dashboard Sekretaris
    protected static bool $isDiscovered = false;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Program Kerja Terdekat')
            ->query(fn (): Builder => ProgramKerja::query()
                ->whereIn('status', ['direncanakan', 'berjalan'])
                ->orderBy('tanggal_mulai'))
            ->columns([
                TextColumn::make('nama')
                    ->label('Program Kerja')
                    ->wrap(),
                TextColumn::make('jenis_kegiatan')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::JENIS_KEGIATAN[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'internal' ? 'warning' : 'info'),
                TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date('d M Y'),
                TextColumn::make('tanggal_selesai')
                    ->label('Selesai')
                    ->date('d M Y'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ProgramKerja::STATUS[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'berjalan' ? 'info' : 'gray'),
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
            ])
            ->defaultPaginationPageOption(5)
            ->paginationPageOptions([5, 10])
            ->emptyStateHeading('Tidak ada program kerja yang akan datang');
    }
}