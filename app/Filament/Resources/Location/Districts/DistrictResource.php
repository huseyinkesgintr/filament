<?php

namespace App\Filament\Resources\Location\Districts;

use App\Filament\Resources\Location\Districts\Pages\CreateDistrict;
use App\Filament\Resources\Location\Districts\Pages\EditDistrict;
use App\Filament\Resources\Location\Districts\Pages\ListDistricts;
use App\Filament\Resources\Location\Districts\Pages\ViewDistrict;
use App\Filament\Resources\Location\Districts\Schemas\DistrictForm;
use App\Filament\Resources\Location\Districts\Schemas\DistrictInfolist;
use App\Filament\Resources\Location\Districts\Tables\DistrictsTable;
use App\Models\Location\District;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DistrictResource extends Resource
{
    protected static ?string $model = District::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'District';

    public static function form(Schema $schema): Schema
    {
        return DistrictForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return DistrictInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DistrictsTable::configure($table);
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
            'index' => ListDistricts::route('/'),
            //'create' => CreateDistrict::route('/create'),
            'view' => ViewDistrict::route('/{record}'),
            //'edit' => EditDistrict::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
