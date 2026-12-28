<?php

namespace App\Filament\Resources\TransaksiKeuangans\Tables;

use App\Contracts\AuditLogWriter;
use App\Models\IuranKasPembayaran;
use App\Models\TransaksiKeuangan;
use App\Services\IuranKasService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiKeuangansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('tanggal_transaksi')
                    ->label('Tanggal Transaksi')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('anggaran.sumber_dana')
                    ->label('Sumber Dana')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_transaksi')
                    ->label('Jenis Transaksi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pemasukan' => 'success',
                        'pengeluaran' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->formatStateUsing(
                        fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->sortable(),

                TextColumn::make('deskripsi')
                    ->label('Keterangan')
                    ->placeholder('-')
                    ->wrap(),

                TextColumn::make('pencatat.name')
                    ->label('Dicatat Oleh')
                    ->placeholder('-'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'valid' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('jenis_transaksi')
                    ->label('Jenis Transaksi')
                    ->options([
                        'pemasukan' => 'Pemasukan',
                        'pengeluaran' => 'Pengeluaran',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'valid' => 'Valid',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->visible(fn (TransaksiKeuangan $record): bool =>
                        $record->status === 'valid'
                        && ($record->anggaran_id === null || $record->anggaran?->status === 'aktif')
                        && (auth()->user()?->can('update', $record) ?? false)
                    ),

                Action::make('cancel')
                    ->label('Batalkan Transaksi')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn (TransaksiKeuangan $record): bool =>
                        $record->status === 'valid'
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
                    ->action(function (TransaksiKeuangan $record, array $data): void {
                        abort_unless(
                            auth()->user()?->can('cancel', $record),
                            403
                        );

                        $actorId = auth()->id();

                        DB::transaction(function () use (
                            $record,
                            $data,
                            $actorId
                        ): void {
                            $transaksi = TransaksiKeuangan::query()
                                ->whereKey($record->getKey())
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($transaksi->status !== 'valid') {
                                throw ValidationException::withMessages([
                                    'alasan_pembatalan' => 'Transaksi sudah dibatalkan.',
                                ]);
                            }

                            $before = [
                                'status' => $transaksi->status,
                                'anggaran_id' => $transaksi->anggaran_id,
                                'jenis_transaksi' => $transaksi->jenis_transaksi,
                                'jumlah' => $transaksi->jumlah,
                            ];

                            $transaksi->update([
                                'status' => 'dibatalkan',
                                'alasan_pembatalan' => $data['alasan_pembatalan'],
                                'cancelled_at' => now(),
                                'cancelled_by' => $actorId,
                            ]);

                            /*
                             * Cari pembayaran Iuran Kas yang terhubung
                             * dengan transaksi yang sedang dibatalkan.
                             */
                            $pembayarans = IuranKasPembayaran::query()
                                ->where('transaksi_keuangan_id', $transaksi->getKey())
                                ->with('iuranKas')
                                ->get();

                            $auditIuran = [];

                            foreach ($pembayarans as $pembayaran) {
                                $iuran = $pembayaran->iuranKas;

                                if (! $iuran) {
                                    continue;
                                }

                                $iuran = $iuran->newQuery()
                                    ->whereKey($iuran->getKey())
                                    ->lockForUpdate()
                                    ->first();

                                if (! $iuran) {
                                    continue;
                                }

                                $beforeIuran = [
                                    'total_dibayar' => $iuran->total_dibayar,
                                    'status' => $iuran->status,
                                ];

                                $iuran = app(IuranKasService::class)
                                    ->sinkronkanStatusPembayaran($iuran);

                                $auditIuran[] = [
                                    'entity_id' => $iuran->getKey(),
                                    'before' => $beforeIuran,
                                    'after' => [
                                        'total_dibayar' => $iuran->total_dibayar,
                                        'status' => $iuran->status,
                                    ],
                                    'context' => [
                                        'transaksi_keuangan_id' => $transaksi->getKey(),
                                        'iuran_kas_pembayaran_id' => $pembayaran->getKey(),
                                        'alasan_pembatalan' => $data['alasan_pembatalan'],
                                    ],
                                ];
                            }

                            $after = [
                                'status' => $transaksi->status,
                                'alasan_pembatalan' => $transaksi->alasan_pembatalan,
                                'cancelled_at' => $transaksi->cancelled_at?->toDateTimeString(),
                                'cancelled_by' => $transaksi->cancelled_by,
                            ];

                            DB::afterCommit(function () use (
                                $transaksi,
                                $before,
                                $after,
                                $auditIuran,
                                $actorId
                            ): void {
                                $writer = app(AuditLogWriter::class);

                                $writer->record(
                                    'transaksi.cancelled',
                                    [
                                        'actor_user_id' => $actorId,
                                        'entity_type' => $transaksi::class,
                                        'entity_id' => $transaksi->getKey(),
                                        'before' => $before,
                                        'after' => $after,
                                        'context' => [
                                            'alasan_pembatalan' => $transaksi->alasan_pembatalan,
                                        ],
                                    ]
                                );

                                foreach ($auditIuran as $audit) {
                                    $writer->record(
                                        'iuran.pembayaran.transaksi_dibatalkan',
                                        [
                                            'actor_user_id' => $actorId,
                                            'entity_type' => \App\Models\IuranKas::class,
                                            'entity_id' => $audit['entity_id'],
                                            'before' => $audit['before'],
                                            'after' => $audit['after'],
                                            'context' => $audit['context'],
                                        ]
                                    );
                                }
                            });
                        });
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ]);
    }
}