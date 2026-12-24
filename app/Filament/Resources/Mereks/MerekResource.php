<?php

namespace App\Filament\Resources\Mereks;

use App\Filament\Resources\Mereks\Pages\CreateMerek;
use App\Filament\Resources\Mereks\Pages\EditMerek;
use App\Filament\Resources\Mereks\Pages\ListMereks;
use App\Filament\Resources\Mereks\Schemas\MerekForm;
use App\Filament\Resources\Mereks\Tables\MereksTable;
use App\Models\Merek;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MerekResource extends Resource
{
    protected static ?string $model = Merek::class;

    protected static ?string $modelLabel = 'Merek';

    protected static ?string $pluralModelLabel = 'Merek';

    protected static ?string $navigationLabel = 'Merek';

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bookmark';


    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return MerekForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MereksTable::configure($table);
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
            'index' => ListMereks::route('/'),
            'create' => CreateMerek::route('/create'),
            'edit' => EditMerek::route('/{record}/edit'),
        ];
    }
}
