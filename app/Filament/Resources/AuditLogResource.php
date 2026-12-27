<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AuditLogResource\Pages\ListAuditLogs;
use App\Models\AuditLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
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
                ->searchable(),

            TextColumn::make('entity_type')
                ->label('Objek')
                ->formatStateUsing(
                    fn (?string $state): string => $state
                        ? class_basename($state)
                        : '-'
                ),

            TextColumn::make('entity_id')
                ->label('ID Objek'),

            TextColumn::make('before')
                ->label('Data Sebelum')
                ->formatStateUsing(
                    fn ($state): string => $state
                        ? json_encode($state, JSON_UNESCAPED_UNICODE)
                        : '-'
                )
                ->wrap(),

            TextColumn::make('after')
                ->label('Data Sesudah')
                ->formatStateUsing(
                    fn ($state): string => $state
                        ? json_encode($state, JSON_UNESCAPED_UNICODE)
                        : '-'
                )
                ->wrap(),

            TextColumn::make('context')
                ->label('Informasi Tambahan')
                ->formatStateUsing(
                    fn ($state): string => $state
                        ? json_encode($state, JSON_UNESCAPED_UNICODE)
                        : '-'
                )
                ->wrap(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditLogs::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('auditlog.view') ?? false;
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
