<?php

namespace App\Filament\Seller\Resources\Orders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
            ]);
    }
}
