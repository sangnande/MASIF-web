<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AturanPoinResource\Pages\ManageAturanPoin;
use App\Filament\Resources\JenisKegiatan;
use App\Models\AturanPoin;
use App\Models\Periode;
use App\Models\ProgramKerja;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AturanPoinResource extends Resource
{
    protected static ?string $model = AturanPoin::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengkaderan';

    protected static ?string $navigationLabel = 'Aturan Poin';

    protected static ?string $modelLabel = 'Aturan Poin';

    protected static ?string $pluralModelLabel = 'Aturan Poin';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_aturan')->required()->maxLength(255),
            Select::make('id_periode')->label('Periode')->options(fn () => Periode::pluck('nama_periode', 'id_periode'))
                ->default(fn () => Periode::where('status', 'aktif')->value('id_periode'))->required(),
            Select::make('jenis_poin')->options(['kehadiran' => 'Kehadiran', 'tambahan' => 'Tambahan'])->required(),
            Select::make('jenis_kegiatan')->options(JenisKegiatan::PILIHAN)->required(),
            Select::make('id_program')->label('Khusus Program Kerja (opsional)')->options(fn () => ProgramKerja::pluck('nama', 'id'))->searchable(),
            TextInput::make('jenis_penerima')->helperText('Contoh: peserta, panitia, ketua pelaksana')->default('peserta')->required(),
            TextInput::make('nilai_poin')->integer()->minValue(0)->required(),
            Select::make('status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->default('aktif')->required(),
            Textarea::make('keterangan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_aturan')->searchable(),
                TextColumn::make('periode.nama_periode')->label('Periode'),
                TextColumn::make('jenis_poin')->badge(),
                TextColumn::make('jenis_kegiatan')->formatStateUsing(fn (string $state) => JenisKegiatan::PILIHAN[$state] ?? $state),
                TextColumn::make('jenis_penerima'),
                TextColumn::make('nilai_poin')->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->filters([SelectFilter::make('jenis_poin')->options(['kehadiran' => 'Kehadiran', 'tambahan' => 'Tambahan'])])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAturanPoin::route('/')];
    }
}
