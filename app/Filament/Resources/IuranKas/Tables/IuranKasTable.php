<?php

namespace App\Filament\Resources\IuranKas\Tables;

use App\Models\IuranKas;
use App\Services\IuranKasService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class IuranKasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('anggota.name')
                    ->label('Nama Anggota')
                    ->description(fn (IuranKas $record): string =>
                        'NIM: ' . ($record->anggota?->nim ?? '-')
                    )
                    ->searchable(),

                TextColumn::make('bulan')
                    ->label('Bulan')
                    ->formatStateUsing(fn ($state): string => [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ][$state] ?? '-'),

                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),

                TextColumn::make('jumlah_tagihan')
                    ->label('Jumlah Tagihan')
                    ->formatStateUsing(fn ($state): string =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    ),

                TextColumn::make('total_dibayar')
                    ->label('Total Dibayar')
                    ->formatStateUsing(fn ($state): string =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    ),

                TextColumn::make('status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lunas' => 'success',
                        'sebagian' => 'warning',
                        'belum_bayar' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lunas' => 'Lunas',
                        'sebagian' => 'Dibayar Sebagian',
                        'belum_bayar' => 'Belum Bayar',
                        default => $state,
                    }),
            ])
            ->filters([
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(fn (): array => IuranKas::query()
                        ->select('tahun')
                        ->distinct()
                        ->orderByDesc('tahun')
                        ->pluck('tahun', 'tahun')
                        ->all()),

                SelectFilter::make('bulan')
                    ->label('Bulan')
                    ->options([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember',
                    ]),

                SelectFilter::make('status')
                    ->label('Status Pembayaran')
                    ->options([
                        'belum_bayar' => 'Belum Bayar',
                        'sebagian' => 'Dibayar Sebagian',
                        'lunas' => 'Lunas',
                    ]),
            ])
            ->recordActions([
                Action::make('riwayatPembayaran')
                    ->label('Riwayat Pembayaran')
                    ->icon('heroicon-o-clock')
                    ->color('info')
                    ->visible(fn (IuranKas $record): bool =>
                        auth()->user()?->canViewIuranKas() ?? false
                    )
                    ->modalHeading('Riwayat Pembayaran Iuran Kas')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (IuranKas $record) => view(
                        'filament.resources.iuran-kas.pages.payment-history',
                        [
                            'pembayarans' => $record->pembayarans()
                                ->with('transaksiKeuangan')
                                ->orderByDesc('tanggal_pembayaran')
                                ->get(),
                        ]
                    )),

                Action::make('catatPembayaran')
                    ->label('Catat Pembayaran')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (IuranKas $record): bool =>
                        $record->status !== 'lunas'
                        && (auth()->user()?->canManageIuranKas() ?? false)
                    )
                    ->modalHeading('Catat Pembayaran Iuran Kas')
                    ->modalDescription(
                        'Masukkan data pembayaran anggota. Pembayaran akan dicatat sebagai transaksi pemasukan.'
                    )
                    ->form([
                        Hidden::make('idempotency_key')
                            ->default(fn (): string => (string) Str::uuid())
                            ->required(),

                        DatePicker::make('tanggal_pembayaran')
                            ->label('Tanggal Pembayaran')
                            ->default(now())
                            ->required(),

                        TextInput::make('jumlah_bayar')
                            ->label('Jumlah Pembayaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0.01)
                            ->step(0.01)
                            ->required(),

                        Select::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->options([
                                'tunai' => 'Tunai',
                                'transfer' => 'Transfer',
                                'lainnya' => 'Lainnya',
                            ])
                            ->placeholder('Pilih metode pembayaran'),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->maxLength(2000),
                    ])
                    ->action(function (IuranKas $record, array $data): void {
                        abort_unless(
                            auth()->user()?->canManageIuranKas(),
                            403
                        );

                        app(IuranKasService::class)
                            ->catatPembayaran($record, $data);
                    }),

                EditAction::make()
                    ->visible(fn (): bool =>
                        auth()->user()?->canManageIuranKas() ?? false
                    ),
            ])
            ->defaultSort('tahun', 'desc');
    }
}