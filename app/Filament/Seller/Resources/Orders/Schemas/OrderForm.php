<?php

namespace App\Filament\Seller\Resources\Orders\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Information')
                    ->description('Core details about this order.')
                    ->icon('heroicon-o-shopping-bag')
                    ->columns(2)
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('seller_total')
                            ->label(__('Total (MAD)'))
                            ->content(function ($record) {
                                if (! $record) return '0.00 MAD';
                                $sellerProfileId = auth()->user()->sellerProfile?->id;
                                $total = $record->items()
                                    ->whereHas('product', fn($q) => $q->where('seller_profile_id', $sellerProfileId))
                                    ->get()
                                    ->sum(fn($item) => $item->quantity * $item->price);
                                return number_format($total, 2) . ' MAD';
                            }),

                        Select::make('status')
                            ->label(__('Order Status'))
                            ->required()
                            ->options([
                                'Order Placed'     => 'Order Placed',
                                'Processing'       => 'Processing',
                                'Shipped'          => 'Shipped',
                                'Out for Delivery' => 'Out for Delivery',
                                'Delivered'        => 'Delivered',
                            ])
                            ->default('Order Placed')
                            ->native(false),

                        TextInput::make('tracking_number')
                            ->label(__('Tracking Number'))
                            ->required()
                            ->readOnly()
                            ->helperText('Auto-generated, do not edit.'),

                        Select::make('payment_status')
                            ->label(__('Payment Status'))
                            ->required()
                            ->options([
                                'pending' => 'Pending',
                                'paid'    => 'Paid',
                                'failed'  => 'Failed',
                            ])
                            ->default('pending')
                            ->native(false),
                    ]),

                Section::make('Shipping Address')
                    ->description('Customer delivery address.')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        Textarea::make('shipping_address')
                            ->label(__('Shipping Address'))
                            ->required()
                            ->columnSpanFull()
                            ->rows(3),
                    ]),

                Section::make('Items')
                    ->description('Items you sold in this order.')
                    ->icon('heroicon-o-bars-4')
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('items')
                            ->label(__('Items'))
                            ->relationship('items', fn ($query) => $query->whereHas('product', fn($q) => $q->where('seller_profile_id', auth()->user()->sellerProfile?->id)))
                            ->schema([
                                \Filament\Forms\Components\Select::make('product_id')
                                    ->label(__('Product'))
                                    ->relationship('product', 'name')
                                    ->disabled(),
                                \Filament\Forms\Components\TextInput::make('quantity')
                                    ->label(__('Quantity'))
                                    ->disabled(),
                                \Filament\Forms\Components\TextInput::make('price')
                                    ->label(__('Price (MAD)'))
                                    ->disabled(),
                            ])
                            ->disableItemCreation()
                            ->disableItemDeletion()
                            ->disableItemMovement()
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
