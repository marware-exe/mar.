<?php

namespace App\Filament\Seller\Resources\Orders;

use App\Filament\Seller\Resources\Orders\Pages\CreateOrder;
use App\Filament\Seller\Resources\Orders\Pages\EditOrder;
use App\Filament\Seller\Resources\Orders\Pages\ListOrders;
use App\Filament\Seller\Resources\Orders\Schemas\OrderForm;
use App\Filament\Seller\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

<<<<<<< HEAD
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
=======
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'My Orders';

    protected static ?string $modelLabel = 'Order';

    protected static ?string $pluralModelLabel = 'Orders';

    protected static ?int $navigationSort = 1;
>>>>>>> fb37c74 (Fix)

    public static function form(Schema $schema): Schema
    {
        return OrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
<<<<<<< HEAD
        return [
            //
        ];
=======
        return [];
>>>>>>> fb37c74 (Fix)
    }

    public static function getPages(): array
    {
        return [
<<<<<<< HEAD
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
=======
            'index'  => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit'   => EditOrder::route('/{record}/edit'),
>>>>>>> fb37c74 (Fix)
        ];
    }
}
