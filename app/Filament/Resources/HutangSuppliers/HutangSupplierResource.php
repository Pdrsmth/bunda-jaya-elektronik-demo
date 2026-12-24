<?php

namespace App\Filament\Resources\HutangSuppliers;

use App\Filament\Resources\HutangSuppliers\Pages\CreateHutangSupplier;
use App\Filament\Resources\HutangSuppliers\Pages\EditHutangSupplier;
use App\Filament\Resources\HutangSuppliers\Pages\ListHutangSuppliers;
use App\Filament\Resources\HutangSuppliers\Schemas\HutangSupplierForm;
use App\Filament\Resources\HutangSuppliers\Tables\HutangSuppliersTable;
use App\Models\HutangSupplier;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HutangSupplierResource extends Resource
{
    protected static ?string $model = HutangSupplier::class;
    protected static ?string $modelLabel = 'Hutang Supplier';
    protected static ?string $pluralModelLabel = 'Hutang Supplier';
    protected static ?string $navigationLabel = 'Hutang Supplier';
    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-up-circle';
// Badge hutang belum lunas jatuh tempo 7 hari.
public static function getNavigationBadge(): ?string
{
    $jumlah = \App\Models\HutangSupplier::where('status', 'Belum Lunas')
        ->whereDate('jatuh_tempo', '<=', today()->addDays(7))
        ->count();

    return $jumlah > 0 ? (string) $jumlah : null;
}

public static function getNavigationBadgeColor(): ?string
{
    return 'danger';
}

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return HutangSupplierForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HutangSuppliersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHutangSuppliers::route('/'),
            'create' => CreateHutangSupplier::route('/create'),
            'edit' => EditHutangSupplier::route('/{record}/edit'),
        ];
    }
    // Hutang dan piutang lahir otomatis dari transaksi,
// tidak dibuat, diedit, atau dihapus manual.
public static function canCreate(): bool
{
    return false;
}

public static function canEdit($record): bool
{
    return false;
}

public static function canDelete($record): bool
{
    return false;
}
}
