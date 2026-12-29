<?php

namespace App\Filament\Resources\Anggarans\Tables;

use App\Contracts\AuditLogWriter;
use App\Models\Anggaran;
use App\Services\AnggaranService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AnggaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jumlah_anggaran')
                    ->label('Jumlah Anggaran')
                    ->formatStateUsing(
                        fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->sortable(),

                TextColumn::make('tahun_anggaran')
                    ->label('Tahun Anggaran')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('-')
                    ->wrap(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status_tampilan')
                    ->label('Status Tampilan')
                    ->options([
                        'aktif' => 'Aktif',
                        'dibatalkan' => 'Dibatalkan',
                        'semua' => 'Semua',
                    ])
                    ->default('aktif')
                    ->modifyQueryUsing(function ($query, array $data): void {
                        $status = $data['value'] ?? null;

                        match ($status) {
                            'dibatalkan' => $query->where('status', 'dibatalkan'),
                            'semua' => $query,
                            default => $query->where('status', 'aktif'),
                        };
                    }),

                SelectFilter::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->options([
                        'Dana Utama Lembaga' => 'Dana Utama Lembaga',
                        'Dana Kas' => 'Dana Kas',
                    ]),
            ])
            ->recordActions([
                Action::make('delete')
                    ->label('Hapus')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->visible(fn (Anggaran $record): bool =>
                        $record->status === 'aktif'
                        && ! $record->transaksiKeuangans()->exists()
                        && (auth()->user()?->can('delete', $record) ?? false)
                    )
                    ->form([
                        Textarea::make('alasan_penghapusan')
                            ->label('Alasan Penghapusan')
                            ->required()
                            ->minLength(10)
                            ->maxLength(2000),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Anggaran $record, array $data): void {
                        abort_unless(
                            auth()->user()?->can('delete', $record),
                            403
                        );
                        app(AnggaranService::class)->delete($record, $data);
                    }),

                EditAction::make()
    ->visible(fn (Anggaran $record): bool =>
        $record->status === 'aktif'
        && (auth()->user()?->can('update', $record) ?? false)
    ),

                Action::make('cancel')
                    ->label('Batalkan Anggaran')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn (Anggaran $record): bool =>
                        $record->status === 'aktif'
                        && (auth()->user()?->can('cancel', $record) ?? false)
                    )
                    ->form([
                        Textarea::make('alasan_pembatalan')
                            ->label('Alasan Pembatalan')
                            ->required()
                            ->minLength(10)
                            ->maxLength(2000),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Anggaran $record, array $data): void {
                        abort_unless(
                            auth()->user()?->can('cancel', $record),
                            403
                        );

                        DB::transaction(function () use ($record, $data): void {
                            $anggaran = Anggaran::query()
                                ->whereKey($record->getKey())
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($anggaran->status !== 'aktif') {
                                throw ValidationException::withMessages([
                                    'alasan_pembatalan' => 'Anggaran sudah dibatalkan.',
                                ]);
                            }

                            $before = [
                                'status' => $anggaran->status,
                                'sumber_dana' => $anggaran->sumber_dana,
                                'jumlah_anggaran' => $anggaran->jumlah_anggaran,
                                'tahun_anggaran' => $anggaran->tahun_anggaran,
                                'keterangan' => $anggaran->keterangan,
                            ];

                            $anggaran->update([
                                'status' => 'dibatalkan',
                                'alasan_pembatalan' => $data['alasan_pembatalan'],
                                'cancelled_at' => now(),
                                'cancelled_by' => auth()->id(),
                            ]);

                            $after = [
                                'status' => $anggaran->status,
                                'alasan_pembatalan' => $anggaran->alasan_pembatalan,
                                'cancelled_at' => $anggaran->cancelled_at?->toDateTimeString(),
                                'cancelled_by' => $anggaran->cancelled_by,
                            ];

                            DB::afterCommit(function () use ($anggaran, $before, $after): void {
                                app(AuditLogWriter::class)->record(
                                    'anggaran.cancelled',
                                    [
                                        'actor_user_id' => auth()->id(),
                                        'entity_type' => $anggaran::class,
                                        'entity_id' => $anggaran->getKey(),
                                        'before' => $before,
                                        'after' => $after,
                                        'context' => [
                                            'alasan_pembatalan' => $anggaran->alasan_pembatalan,
                                        ],
                                    ]
                                );
                            });
                        });
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}