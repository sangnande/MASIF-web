<?php

namespace App\Filament\Resources\IuranKas;

use App\Filament\Resources\IuranKas\Pages\CreateIuranKas;
use App\Filament\Resources\IuranKas\Pages\EditIuranKas;
use App\Filament\Resources\IuranKas\Pages\ListIuranKas;
use App\Filament\Resources\IuranKas\Schemas\IuranKasForm;
use App\Filament\Resources\IuranKas\Tables\IuranKasTable;
use App\Models\IuranKas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class IuranKasResource extends Resource
{
    protected static ?string $model = IuranKas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Keuangan';

    protected static ?string $navigationLabel = 'Iuran Kas Anggota';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'id';

    public static function canViewAny(): bool
    {
        return Auth::user()?->canViewIuranKas() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->canManageIuranKas() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->canManageIuranKas() ?? false;
    }

    public static function canView(Model $record): bool
    {
        return Auth::user()?->canViewIuranKas() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return IuranKasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IuranKasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIuranKas::route('/'),
            'create' => CreateIuranKas::route('/create'),
            'edit' => EditIuranKas::route('/{record}/edit'),
        ];
    }
}