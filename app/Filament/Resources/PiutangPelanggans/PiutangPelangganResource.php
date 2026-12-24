<?php

namespace App\Filament\Resources\PiutangPelanggans;

use App\Filament\Resources\PiutangPelanggans\Pages\CreatePiutangPelanggan;
use App\Filament\Resources\PiutangPelanggans\Pages\EditPiutangPelanggan;
use App\Filament\Resources\PiutangPelanggans\Pages\ListPiutangPelanggans;
use App\Filament\Resources\PiutangPelanggans\Schemas\PiutangPelangganForm;
use App\Filament\Resources\PiutangPelanggans\Tables\PiutangPelanggansTable;
use App\Models\PiutangPelanggan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PiutangPelangganResource extends Resource
{
    protected static ?string $model = PiutangPelanggan::class;

    protected static ?string $modelLabel = 'Piutang Pelanggan';
    protected static ?string $pluralModelLabel = 'Piutang Pelanggan';
    protected static ?string $navigationLabel = 'Piutang Pelanggan';
    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 4;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-circle';
// Badge piutang pelanggan yang belum lunas.
public static function getNavigationBadge(): ?string
{
    $jumlah = \App\Models\PiutangPelanggan::where('status', 'Belum Lunas')->count();

    return $jumlah > 0 ? (string) $jumlah : null;
}

public static function getNavigationBadgeColor(): ?string
{
    return 'info';
}

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PiutangPelangganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PiutangPelanggansTable::configure($table);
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
            'index' => ListPiutangPelanggans::route('/'),
            'create' => CreatePiutangPelanggan::route('/create'),
            'edit' => EditPiutangPelanggan::route('/{record}/edit'),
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
