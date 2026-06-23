<?php

namespace App\Filament\Resources\SellerProfiles\Schemas;

<<<<<<< HEAD
=======
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
>>>>>>> fb37c74 (Fix)
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SellerProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
<<<<<<< HEAD
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('store_name')
                    ->required(),
                TextInput::make('store_slug')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
=======
                Section::make('Seller Details')
                    ->description('Account and store information.')
                    ->icon('heroicon-o-building-storefront')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label('Account Owner')
                            ->required()
                            ->options(User::all()->pluck('name', 'id'))
                            ->searchable()
                            ->native(false),

                        Select::make('status')
                            ->label('Application Status')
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
                            ->label('Store Name')
                            ->required(),

                        TextInput::make('store_slug')
                            ->label('Store URL Slug')
                            ->required()
                            ->helperText('e.g. "vintage-club" → /store/vintage-club'),

                        Textarea::make('description')
                            ->label('Store Description')
                            ->rows(3)
                            ->columnSpan(2),
                    ]),
>>>>>>> fb37c74 (Fix)
            ]);
    }
}
