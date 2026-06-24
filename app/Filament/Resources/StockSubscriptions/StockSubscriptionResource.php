<?php

namespace App\Filament\Resources\StockSubscriptions;

use App\Filament\Resources\StockSubscriptions\Pages\CreateStockSubscription;
use App\Filament\Resources\StockSubscriptions\Pages\EditStockSubscription;
use App\Filament\Resources\StockSubscriptions\Pages\ListStockSubscriptions;
use App\Filament\Resources\StockSubscriptions\Schemas\StockSubscriptionForm;
use App\Filament\Resources\StockSubscriptions\Tables\StockSubscriptionsTable;
use App\Models\StockSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StockSubscriptionResource extends Resource
{
    protected static ?string $model = StockSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return StockSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StockSubscriptionsTable::configure($table);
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
            'index' => ListStockSubscriptions::route('/'),
            'create' => CreateStockSubscription::route('/create'),
            'edit' => EditStockSubscription::route('/{record}/edit'),
        ];
    }
}
