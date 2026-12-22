<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages\ListRoles;
use App\Models\Role;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Akses';

    protected static ?string $navigationLabel = 'Role';

    protected static ?string $modelLabel = 'Role';

    protected static ?string $pluralModelLabel = 'Role';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama_role')->label('Role')->searchable(),
            TextColumn::make('jenis_role')->label('Jenis'),
            TextColumn::make('deskripsi')->label('Deskripsi')->wrap(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListRoles::route('/')];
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
