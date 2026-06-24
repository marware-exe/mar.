<?php

namespace App\Filament\Resources\SellerProfiles\Schemas;

use App\Models\User;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SellerProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Seller Details')
                    ->description('Account and store information.')
                    ->icon('heroicon-o-building-storefront')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label(__('Account Owner'))
                            ->required()
                            ->options(User::all()->pluck('name', 'id'))
                            ->searchable()
                            ->native(false),

                        Select::make('status')
                            ->label(__('Application Status'))
                            ->required()
                            ->options([
                                'pending'  => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->native(false)
                            ->helperText('Approve or reject this seller application.'),

                        TextInput::make('store_name')
                            ->label(__('Store Name'))
                            ->required(),

                        TextInput::make('store_slug')
                            ->label(__('Store URL Slug'))
                            ->required()
                            ->helperText('e.g. "vintage-club" → /store/vintage-club'),

                        Textarea::make('description')
                            ->label(__('Store Description'))
                            ->rows(3)
                            ->columnSpan(2),
                    ]),
            ]);
    }
}
