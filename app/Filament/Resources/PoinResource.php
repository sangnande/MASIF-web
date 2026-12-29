<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PoinResource\Pages\ManagePoin;
use App\Models\Anggota;
use App\Models\AturanPoin;
use App\Models\Poin;
use App\Models\SesiAbsensi;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PoinResource extends Resource
{
    protected static ?string $model = Poin::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengkaderan';

    protected static ?string $navigationLabel = 'Riwayat & Poin Tambahan';

    protected static ?string $modelLabel = 'Riwayat & Poin Tambahan';

    protected static ?string $pluralModelLabel = 'Riwayat & Poin Tambahan';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('id_sesi')->label('Sesi kegiatan')->options(fn () => SesiAbsensi::orderByDesc('tanggal')->pluck('nama_sesi', 'id_sesi'))->required(),
            Select::make('id_aturan_poin')->label('Aturan poin tambahan')->required()->live()
                ->options(fn () => AturanPoin::where('jenis_poin', 'tambahan')->where('status', 'aktif')->get()
                    ->mapWithKeys(fn ($a) => [$a->id_aturan_poin => "$a->nama_aturan ($a->nilai_poin poin)"])),
            Select::make('id_anggota')->label('Anggota')->required()->searchable()
                ->options(fn (Get $get) => Anggota::where('status_anggota', 'aktif')
                    ->whereHas('keanggotaans', fn ($q) => $q->where('status', 'aktif')
                        ->where('id_periode', AturanPoin::find($get('id_aturan_poin'))?->id_periode))
                    ->orderBy('nama')->pluck('nama', 'id_anggota')),
            TextInput::make('keterangan')->required()->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('anggota.nama')->searchable(),
                TextColumn::make('sesi.nama_sesi')->label('Kegiatan'),
                TextColumn::make('aturanPoin.nama_aturan')->label('Aturan'),
                TextColumn::make('jumlah_poin')->label('Poin'),
                TextColumn::make('keterangan'),
            ])
            ->filters([SelectFilter::make('id_anggota')->label('Anggota')->options(fn () => Anggota::orderBy('nama')->pluck('nama', 'id_anggota'))]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePoin::route('/')];
    }
}
