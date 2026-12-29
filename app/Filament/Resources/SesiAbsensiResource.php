<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisKegiatan;
use App\Filament\Resources\SesiAbsensiResource\Pages\ManageSesiAbsensi;
use App\Models\Anggota;
use App\Models\AturanPoin;
use App\Models\Periode;
use App\Models\ProgramKerja;
use App\Models\SesiAbsensi;
use App\Services\PoinService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SesiAbsensiResource extends Resource
{
    protected static ?string $model = SesiAbsensi::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengkaderan';

    protected static ?string $navigationLabel = 'Sesi Absensi';

    protected static ?string $modelLabel = 'Sesi Absensi';

    protected static ?string $pluralModelLabel = 'Sesi Absensi';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_sesi')->required()->maxLength(255),
            Select::make('jenis_kegiatan')->options(JenisKegiatan::PILIHAN)->required()->live()->disabled(fn (?SesiAbsensi $record) => $record?->status === 'final'),
            Select::make('id_program')->label('Program Kerja')->options(fn () => ProgramKerja::pluck('nama', 'id'))->searchable()
                ->visible(fn (Get $get) => $get('jenis_kegiatan') === 'program_kerja')
                ->required(fn (Get $get) => $get('jenis_kegiatan') === 'program_kerja')
                ->disabled(fn (?SesiAbsensi $record) => $record?->status === 'final'),
            Select::make('id_periode')
                ->label('Periode')
                ->options(fn () => Periode::query()
                    ->orderByDesc('tanggal_mulai')
                    ->pluck('nama_periode', 'id_periode'))
                ->searchable()
                ->required()
                ->disabled(fn (?SesiAbsensi $record) => $record?->status === 'final'),
            DatePicker::make('tanggal')->required()->disabled(fn (?SesiAbsensi $record) => $record?->status === 'final'),
            Textarea::make('keterangan'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('tanggal')->date('d M Y')->sortable(),
                TextColumn::make('nama_sesi')->searchable(),
                TextColumn::make('jenis_kegiatan')->formatStateUsing(fn (string $state) => JenisKegiatan::PILIHAN[$state] ?? $state),
                TextColumn::make('program')->label('Program Kerja')->state(fn (SesiAbsensi $record) => ProgramKerja::find($record->id_program)?->nama)->placeholder('-'),
                TextColumn::make('hadir')->state(fn (SesiAbsensi $record) => $record->status === 'final'
                    ? $record->absensis()->where('status_kehadiran', 'hadir')->count().' / '.$record->absensis()->count() : '-'),
                TextColumn::make('status')->badge()->color(fn (string $state) => $state === 'final' ? 'success' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('jenis_kegiatan')->options(JenisKegiatan::PILIHAN),
                SelectFilter::make('status')->options(['draf' => 'Draf', 'final' => 'Final']),
            ])
            ->recordActions([
                Action::make('kehadiran')
                    ->label(fn (SesiAbsensi $record) => $record->status === 'final' ? 'Koreksi hadir' : 'Isi hadir')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->authorize(fn () => auth()->user()->hasPermission('absensi.manage'))
                    ->modalDescription('Yang tidak dicentang tercatat tidak hadir.')
                    ->fillForm(fn (SesiAbsensi $record) => ['hadir' => $record->absensis()->where('status_kehadiran', 'hadir')->pluck('id_anggota')->all()])
                    ->schema(fn (SesiAbsensi $record) => [
                        CheckboxList::make('hadir')->label('Anggota yang hadir')
                            ->options(self::peserta($record)->mapWithKeys(fn (Anggota $a) => [$a->id_anggota => "$a->nama ($a->nim)"]))
                            ->searchable()->bulkToggleable()->columns(2),
                    ])
                    ->action(fn (SesiAbsensi $record, array $data) => self::simpanKehadiran($record, array_map('intval', $data['hadir'] ?? []))),
                EditAction::make(),
            ]);
    }

    /** Draf: anggota aktif pada periode sesi. Final: yang sudah tercatat. */
    private static function peserta(SesiAbsensi $sesi): Collection
    {
        $query = Anggota::query()->orderBy('nama');

        if ($sesi->status === 'final') {
            return $query->whereIn('id_anggota', $sesi->absensis()->pluck('id_anggota'))->get();
        }

        if ($sesi->id_periode === null) {
            return collect();
        }

        return $query->where('status_anggota', 'aktif')
            ->whereHas('keanggotaans', fn ($q) =>
                $q->where('id_periode', $sesi->id_periode)
                    ->where('status', 'aktif'))
            ->get();
    }

    private static function simpanKehadiran(SesiAbsensi $sesi, array $hadir): void
    {
        $gagal = fn (string $pesan) => Notification::make()->title($pesan)->danger()->send();
        $sesi->refresh();

        if ($sesi->status !== 'final') {
            if ($sesi->id_periode === null) {
                $gagal('Sesi belum memiliki periode.');

                return;
            }

            $adaAturan = AturanPoin::where('id_periode', $sesi->id_periode)->where('jenis_kegiatan', $sesi->jenis_kegiatan)
                ->where('jenis_poin', 'kehadiran')->where('status', 'aktif')
                ->where(fn ($q) => $q->whereNull('id_program')->orWhere('id_program', $sesi->id_program))->exists();

            if (self::peserta($sesi)->isEmpty()) {
                $gagal('Belum ada anggota aktif pada periode sesi.');

                return;
            }
            if (! $adaAturan) {
                $gagal('Buat dulu aturan poin kehadiran untuk jenis kegiatan ini.');

                return;
            }

            app(PoinService::class)->finalisasi($sesi, $hadir, auth()->id());
        } else {
            DB::transaction(function () use ($sesi, $hadir): void {
                foreach ($sesi->absensis()->get() as $absensi) {
                    app(PoinService::class)->koreksiAbsensi($absensi, in_array($absensi->id_anggota, $hadir, true), auth()->id());
                }
            });
        }

        Notification::make()->title('Kehadiran disimpan')->success()->send();
    }

    public static function getPages(): array
    {
        return ['index' => ManageSesiAbsensi::route('/')];
    }
}
