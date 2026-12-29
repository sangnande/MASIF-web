<?php

namespace App\Filament\Resources\Anggarans;

use App\Filament\Resources\Anggarans\Pages\CreateAnggaran;
use App\Filament\Resources\Anggarans\Pages\EditAnggaran;
use App\Filament\Resources\Anggarans\Pages\ListAnggarans;
use App\Filament\Resources\Anggarans\Schemas\AnggaranForm;
use App\Filament\Resources\Anggarans\Tables\AnggaransTable;
use App\Models\Anggaran;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AnggaranResource extends Resource
{
    protected static ?string $model = Anggaran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWallet;

    protected static string|\UnitEnum|null $navigationGroup = 'Keuangan';

    protected static ?string $navigationLabel = 'Anggaran';

    protected static ?string $modelLabel = 'Anggaran';

    protected static ?string $pluralModelLabel = 'Anggaran';

    public static function form(Schema $schema): Schema
    {
        return AnggaranForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnggaransTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnggarans::route('/'),
            'create' => CreateAnggaran::route('/create'),
            'edit' => EditAnggaran::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return Auth::user()?->canViewAnggaran() ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->canManageAnggaran() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return $record->status === 'aktif'
            && (Auth::user()?->canManageAnggaran() ?? false);
    }

    public static function canView(Model $record): bool
    {
        return Auth::user()?->canViewAnggaran() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return $record->status === 'aktif'
            && ! $record->transaksiKeuangans()->exists()
            && (Auth::user()?->canManageAnggaran() ?? false);
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
