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

class RekapAbsensi extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengkaderan';

    protected static ?string $title = 'Rekap Absensi';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission('absensi.view_all') ?? false;
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([EmbeddedTable::make()]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->records(fn (array $filters) => app(PoinService::class)->rekapKehadiran(((int) ($filters['periode']['value'] ?? 0)) ?: null)
                ->mapWithKeys(function ($a) {
                    $total = $a->total_hadir + $a->total_tidak_hadir;

                    return [$a->id_anggota => [
                        'nim' => $a->nim, 'nama' => $a->nama, 'hadir' => $a->total_hadir, 'tidak_hadir' => $a->total_tidak_hadir,
                        'persentase' => $total ? round($a->total_hadir / $total * 100).'%' : '-',
                    ]];
                }))
            ->columns([
                TextColumn::make('nim')->label('NIM'),
                TextColumn::make('nama'),
                TextColumn::make('hadir'),
                TextColumn::make('tidak_hadir'),
                TextColumn::make('persentase'),
            ])
            ->filters([SelectFilter::make('periode')->options(fn () => Periode::pluck('nama_periode', 'id_periode')->all())]);
    }
}
