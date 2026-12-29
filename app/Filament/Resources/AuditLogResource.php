<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages\ListAuditLogs;
use App\Models\AuditLog;
use App\Support\AuditLogPresenter;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Akses';

    protected static ?string $navigationLabel = 'Audit Log';

    protected static ?string $modelLabel = 'Audit Log';

    protected static ?string $pluralModelLabel = 'Audit Log';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        $presenter = app(AuditLogPresenter::class);

        return $table->columns([
            TextColumn::make('created_at')
                ->label('Waktu')
                ->dateTime('d/m/Y H:i:s')
                ->sortable(),

            TextColumn::make('actor.name')
                ->label('Pelaku')
                ->placeholder('Tidak diketahui')
                ->searchable(),

            TextColumn::make('action')
                ->label('Aktivitas')
                ->formatStateUsing(fn (?string $state): string =>
                    $presenter->activityLabel($state)
                )
                ->searchable(),

            TextColumn::make('entity_type')
                ->label('Objek')
                ->formatStateUsing(
                    fn (?string $state): string => $state
                        ? $presenter->entityLabel($state)
                        : '-'
                ),

            TextColumn::make('entity_id')
                ->label('ID Objek'),

            TextColumn::make('before_display')
                ->label('Data Sebelum')
                ->wrap(),

            TextColumn::make('after_display')
                ->label('Data Sesudah')
                ->wrap(),

            TextColumn::make('context_display')
                ->label('Informasi Tambahan')
                ->wrap(),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();

        // Super Admin dapat melihat seluruh Audit Log.
        if ($user?->isSuperAdmin()) {
            return $query;
        }

        // Admin Keuangan hanya dapat melihat aktivitas keuangan.
        if ($user?->hasRole('Admin Keuangan')) {
            return $query->where(function (Builder $query) {
                $query->where('action', 'like', 'anggaran.%')
                    ->orWhere('action', 'like', 'transaksi.%')
                    ->orWhere('action', 'like', 'iuran.%');
            });
        }

        // Role lain tidak mendapatkan data Audit Log.
        return $query->whereRaw('1 = 0');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditLogs::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user !== null
            && (
                $user->isSuperAdmin()
                || $user->hasRole('Admin Keuangan')
            );
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}