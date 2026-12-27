<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages\EditRole;
use App\Filament\Resources\RoleResource\Pages\ListRoles;
use App\Models\Role;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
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
        return $schema->components([
            TextInput::make('nama_role')->label('Nama role')->disabled(),
            TextInput::make('deskripsi')->label('Deskripsi')->disabled(),
            CheckboxList::make('permissions')
                ->label('Permission role')
                ->relationship('permissions', 'nama_permission')
                ->getOptionLabelFromRecordUsing(
                    fn ($record): string => $record->nama_permission.' ('.$record->kode_permission.')',
                )
                ->columns(2)
                ->searchable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('nama_role')->label('Role')->searchable(),
            TextColumn::make('jenis_role')->label('Jenis'),
            TextColumn::make('deskripsi')->label('Deskripsi')->wrap(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermission('role.assign') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $_record): bool
    {
        $user = auth()->user();

        return $user?->hasPermission('user.manage') === true
            && $user->hasPermission('role.assign');
    }

    public static function canDelete(Model $_record): bool
    {
        return false;
    }
}
