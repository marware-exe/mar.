<?php

namespace App\Filament\Seller\Resources\Products\Schemas;

<<<<<<< HEAD
=======
use App\Models\Category;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
>>>>>>> fb37c74 (Fix)
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
<<<<<<< HEAD
=======
use Illuminate\Support\Str;
>>>>>>> fb37c74 (Fix)

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
<<<<<<< HEAD
                TextInput::make('seller_profile_id')
                    ->required()
                    ->numeric(),
                TextInput::make('category_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('compare_at_price')
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('brand')
                    ->required(),
                TextInput::make('tags'),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_new_arrival')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
=======
                Section::make('Product Info')
                    ->description('Basic product details visible to customers.')
                    ->icon('heroicon-o-tag')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Product Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) =>
                                $set('slug', Str::slug($state))
                            )
                            ->columnSpan(2),

                        TextInput::make('slug')
                            ->label('URL Slug')
                            ->required()
                            ->helperText('Auto-generated from name. Only change if needed.'),

                        TextInput::make('brand')
                            ->label('Brand')
                            ->required(),

                        Select::make('category_id')
                            ->label('Category')
                            ->required()
                            ->options(Category::all()->pluck('name', 'id'))
                            ->searchable()
                            ->native(false),

                        TextInput::make('tags')
                            ->label('Tags')
                            ->helperText('Comma-separated, e.g. vintage,summer,sale')
                            ->columnSpan(2),

                        Textarea::make('description')
                            ->label('Description (English)')
                            ->required()
                            ->rows(3)
                            ->columnSpan(2),

                        Textarea::make('description_fr')
                            ->label('Description (French)')
                            ->rows(3)
                            ->columnSpan(2),

                        Textarea::make('description_ar')
                            ->label('Description (Arabic)')
                            ->rows(3)
                            ->columnSpan(2),
                    ]),

                Section::make('Pricing & Stock')
                    ->description('Set your prices in MAD and available stock.')
                    ->icon('heroicon-o-currency-dollar')
                    ->columns(3)
                    ->schema([
                        TextInput::make('price')
                            ->label('Price')
                            ->required()
                            ->numeric()
                            ->suffix('MAD')
                            ->minValue(0),

                        TextInput::make('compare_at_price')
                            ->label('Compare-at Price')
                            ->numeric()
                            ->suffix('MAD')
                            ->helperText('Original price (shows as strikethrough).')
                            ->minValue(0),

                        TextInput::make('stock')
                            ->label('Stock Quantity')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ]),

                Section::make('Visibility')
                    ->description('Control where this product appears in the store.')
                    ->icon('heroicon-o-eye')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active (Visible in store)')
                            ->required()
                            ->default(true),

                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->required(),

                        Toggle::make('is_new_arrival')
                            ->label('New Arrival')
                            ->required(),
                    ]),

                Section::make('Product Images')
                    ->description('Upload photos for your product gallery.')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('gallery')
                            ->label('Gallery Images')
                            ->collection('gallery')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->imageEditor()
                            ->maxFiles(8)
                            ->columnSpanFull(),
                    ]),
>>>>>>> fb37c74 (Fix)
            ]);
    }
}
