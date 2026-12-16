<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages\ListPermissions;
use App\Models\Permission;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Akses';

    protected static ?string $navigationLabel = 'Permission';

    protected static ?string $modelLabel = 'Permission';

    protected static ?string $pluralModelLabel = 'Permission';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('kode_permission')->label('Kode')->searchable(),
            TextColumn::make('nama_permission')->label('Nama'),
            TextColumn::make('deskripsi')->label('Deskripsi')->wrap(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPermissions::route('/')];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('user.manage') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $_record): bool
    {
        return false;
    }

    public static function canDelete(Model $_record): bool
    {
        return false;
    }
}
