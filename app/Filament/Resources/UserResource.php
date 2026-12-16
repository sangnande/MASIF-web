<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Resources\UserResource\RelationManagers\UserRolesRelationManager;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Akses';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun')->schema([
                TextInput::make('name')->label('Nama')->required()->maxLength(255),
                TextInput::make('username')->label('Username')->required()->maxLength(255),
                TextInput::make('email')->label('Email')->email()->required()->maxLength(255),
                Select::make('status_akun')
                    ->label('Status akun')
                    ->options(['pending' => 'Menunggu', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->label('Email terverifikasi pada')
                    ->helperText('Isi setelah verifikasi email; akun tetap perlu berstatus aktif untuk masuk panel.')
                    ->nullable(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable(),
            TextColumn::make('username')->label('Username')->searchable(),
            TextColumn::make('email')->label('Email')->searchable(),
            TextColumn::make('status_akun')->label('Status akun')->badge(),
        ]);
    }

    public static function getRelations(): array
    {
        return [UserRolesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $_record): bool
    {
        return false;
    }
}
