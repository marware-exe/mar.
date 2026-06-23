<?php

namespace App\Filament\Seller\Resources\Orders\Schemas;

<<<<<<< HEAD
=======
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
>>>>>>> fb37c74 (Fix)
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
<<<<<<< HEAD
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('guest_email')
                    ->email(),
                TextInput::make('guest_name'),
                TextInput::make('total_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('status')
                    ->required()
                    ->default('Order Placed'),
                TextInput::make('tracking_number')
                    ->required(),
                TextInput::make('payment_method')
                    ->required()
                    ->default('PayPal'),
                TextInput::make('payment_status')
                    ->required()
                    ->default('pending'),
                Textarea::make('shipping_address')
                    ->required()
                    ->columnSpanFull(),
=======
                Section::make('Order Information')
                    ->description('Core details about this order.')
                    ->icon('heroicon-o-shopping-bag')
                    ->columns(2)
                    ->schema([
                        TextInput::make('total_price')
                            ->label('Total Price (MAD)')
                            ->required()
                            ->numeric()
                            ->suffix('MAD')
                            ->prefix(null),

                        Select::make('status')
                            ->label('Order Status')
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
                            ->label('Tracking Number')
                            ->required()
                            ->readOnly()
                            ->helperText('Auto-generated, do not edit.'),

                        Select::make('payment_status')
                            ->label('Payment Status')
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
                            ->label('Shipping Address')
                            ->required()
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
>>>>>>> fb37c74 (Fix)
            ]);
    }
}
