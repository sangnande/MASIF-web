<?php

namespace App\Filament\Pages;

use App\Models\Periode;
use App\Services\PoinService;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RankingPoin extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengkaderan';

    protected static ?string $title = 'Peringkat Poin';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('poin.view_all') ?? false;
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(function (array $filters) {
                $semua = app(PoinService::class)->peringkat(((int) ($filters['periode']['value'] ?? 0)) ?: null);

                // Total yang sama mendapat peringkat yang sama (1, 1, 3).
                return $semua->mapWithKeys(fn ($a) => [$a->id_anggota => [
                    'peringkat' => $semua->filter(fn ($b) => (int) $b->total_poin > (int) $a->total_poin)->count() + 1,
                    'nim' => $a->nim, 'nama' => $a->nama, 'total' => (int) $a->total_poin,
                ]]);
            })
            ->columns([
                TextColumn::make('peringkat'),
                TextColumn::make('nama'),
                TextColumn::make('nim')->label('NIM'),
                TextColumn::make('total')->label('Total poin'),
            ])
            ->filters([SelectFilter::make('periode')->options(fn () => Periode::pluck('nama_periode', 'id_periode')->all())]);
    }
}
