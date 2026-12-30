<?php

namespace App\Filament\Resources\Periodes;

use App\Filament\Resources\Periodes\Pages\CreatePeriode;
use App\Filament\Resources\Periodes\Pages\EditPeriode;
use App\Filament\Resources\Periodes\Pages\ListPeriodes;
use App\Filament\Resources\Periodes\Schemas\PeriodeForm;
use App\Filament\Resources\Periodes\Tables\PeriodesTable;
use App\Models\Periode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PeriodeResource extends Resource
{
    protected static ?string $model = Periode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'Keanggotaan';

    protected static ?string $navigationLabel = 'Periode Kepengurusan';

    protected static ?string $modelLabel = 'Periode Kepengurusan';

    protected static ?string $pluralModelLabel = 'Periode Kepengurusan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama_periode';

    public static function form(Schema $schema): Schema
    {
        return PeriodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeriodesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPeriodes::route('/'),
            'create' => CreatePeriode::route('/create'),
            'edit' => EditPeriode::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->hasPermission('periode.manage') ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->hasPermission('periode.manage') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return Auth::user()?->hasPermission('periode.manage') ?? false;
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
