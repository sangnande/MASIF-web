<?php

namespace App\Filament\Resources\TransaksiKeuangans\Schemas;

use App\Models\Anggaran;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransaksiKeuanganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('anggaran_id')
                    ->label('Sumber Anggaran')
                    ->options(fn () => Anggaran::query()
                        ->where('status', 'aktif')
                        ->get()
                        ->mapWithKeys(fn ($anggaran) => [
                            $anggaran->id => $anggaran->sumber_dana
                                . ' - Rp '
                                . number_format((float) $anggaran->jumlah_anggaran, 0, ',', '.'),
                        ])
                    )
                    ->searchable()
                    ->placeholder('Tidak terkait anggaran')
                    ->native(false),

                Select::make('jenis_transaksi')
                    ->label('Jenis Transaksi')
                    ->options([
                        'pemasukan' => 'Pemasukan',
                        'pengeluaran' => 'Pengeluaran',
                    ])
                    ->required()
                    ->native(false),

                DatePicker::make('tanggal_transaksi')
                    ->label('Tanggal Transaksi')
                    ->required()
                    ->native(false)
                    ->default(now()),

                TextInput::make('jumlah')
                    ->label('Jumlah Transaksi')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0.01)
                    ->required(),

                Textarea::make('deskripsi')
                    ->label('Keterangan Transaksi')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
