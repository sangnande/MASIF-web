<?php

namespace App\Filament\Resources\IuranKas\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IuranKasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Anggota')
                    ->relationship(
                        name: 'anggota',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => $query
                            ->whereHas(
                                'roles',
                                fn ($roleQuery) => $roleQuery
                                    ->where('nama_role', 'Anggota')
                            )
                            ->whereDoesntHave(
                                'roles',
                                fn ($roleQuery) => $roleQuery
                                    ->whereIn('nama_role', [
                                        'Super Admin',
                                        'Admin Keuangan',
                                    ])
                            )
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn (User $record): string =>
                            $record->name . ' - ' . ($record->nim ?? 'Tanpa NIM')
                    )
                    ->searchable(['name', 'nim'])
                    ->preload()
                    ->required(),

                Select::make('bulan')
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
                    ])
                    ->required(),

                TextInput::make('tahun')
                    ->label('Tahun')
                    ->numeric()
                    ->default(now()->year)
                    ->minValue(2020)
                    ->maxValue(2100)
                    ->required(),

                TextInput::make('jumlah_tagihan')
                    ->label('Jumlah Tagihan')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(1)
                    ->required(),

                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}