<?php

namespace App\Filament\Resources\SellerProfiles;

use App\Filament\Resources\SellerProfiles\Pages\CreateSellerProfile;
use App\Filament\Resources\SellerProfiles\Pages\EditSellerProfile;
use App\Filament\Resources\SellerProfiles\Pages\ListSellerProfiles;
use App\Filament\Resources\SellerProfiles\Schemas\SellerProfileForm;
use App\Filament\Resources\SellerProfiles\Tables\SellerProfilesTable;
use App\Models\SellerProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SellerProfileResource extends Resource
{
    protected static ?string $model = SellerProfile::class;

    public static function getModelLabel(): string
    {
        return __('Seller Profile');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Seller Profiles');
    }

    public static function getNavigationLabel(): string
    {
        return __('Seller Profiles');
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SellerProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SellerProfilesTable::configure($table);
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
            'index' => ListSellerProfiles::route('/'),
            'create' => CreateSellerProfile::route('/create'),
            'edit' => EditSellerProfile::route('/{record}/edit'),
        ];
    }
}
