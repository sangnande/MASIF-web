<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\Role;
use App\Models\Periode;
use App\Models\User;
use App\Models\UserRole;
use App\Services\RoleAssignmentService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class UserRolesRelationManager extends RelationManager
{
    protected static string $relationship = 'userRoles';

    protected static ?string $title = 'Penugasan Role';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('role.nama_role')->label('Role'),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('tanggal_mulai')->label('Mulai')->date(),
                TextColumn::make('tanggal_berakhir')->label('Berakhir')->date(),
                TextColumn::make('periode.nama_periode')
                    ->label('Periode')
                    ->placeholder('Global'),
            ])
            ->headerActions([
                Action::make('assignRole')
                    ->label('Tambah role')
                    ->visible(fn (): bool => auth()->user()?->hasPermission('role.assign') ?? false)
                    ->form([
                        Select::make('id_role')->label('Role')->options(Role::query()->orderBy('nama_role')->pluck('nama_role', 'id_role'))->required(),
                        Select::make('id_periode')
                            ->label('Periode')
                            ->options(Periode::query()
                                ->orderByDesc('tanggal_mulai')
                                ->pluck('nama_periode', 'id_periode'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Kosongkan jika role bersifat global.'),
                        DatePicker::make('tanggal_mulai')->label('Tanggal mulai')->default(today())->required(),
                    ])
                    ->action(function (array $data): void {
                        app(RoleAssignmentService::class)->assign(
                            $this->getOwnerUser(),
                            Role::query()->findOrFail($data['id_role']),
                            isset($data['id_periode']) ? (int) $data['id_periode'] : null,
                            $data['tanggal_mulai'],
                        );
                    }),
                Action::make('replaceRole')
                    ->label('Ganti role')
                    ->visible(fn (): bool => auth()->user()?->hasPermission('role.assign') ?? false)
                    ->form([
                        Select::make('id_role')->label('Role pengganti')->options(Role::query()->orderBy('nama_role')->pluck('nama_role', 'id_role'))->required(),
                        Select::make('id_periode')
                            ->label('Periode')
                            ->options(Periode::query()
                                ->orderByDesc('tanggal_mulai')
                                ->pluck('nama_periode', 'id_periode'))
                            ->searchable()
                            ->nullable()
                            ->helperText('Kosongkan jika role bersifat global.'),
                        DatePicker::make('tanggal_mulai')->label('Tanggal mulai')->default(today())->required(),
                    ])
                    ->action(function (array $data): void {
                        app(RoleAssignmentService::class)->changeRole(
                            $this->getOwnerUser(),
                            Role::query()->findOrFail($data['id_role']),
                            isset($data['id_periode']) ? (int) $data['id_periode'] : null,
                            $data['tanggal_mulai'],
                        );
                    }),
            ])
            ->recordActions([
                Action::make('revoke')
                    ->label('Cabut role')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (UserRole $record): bool => $record->status === 'aktif' && $record->role?->jenis_role === 'admin' && (auth()->user()?->hasPermission('role.assign') ?? false))
                    ->action(fn (UserRole $record) => app(RoleAssignmentService::class)->revoke($this->getOwnerUser(), $record)),
            ]);
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        $user = auth()->user();

        return $ownerRecord instanceof User
            && $pageClass === EditUser::class
            && $user instanceof User
            && $user->hasPermission('user.manage')
            && $user->hasPermission('role.assign');
    }

    private function getOwnerUser(): User
    {
        $owner = $this->getOwnerRecord();

        if (! $owner instanceof User) {
            throw new LogicException('User role assignments must belong to a user record.');
        }

        return $owner;
    }
}
