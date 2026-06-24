<?php

namespace App\Filament\Resources\PromoCodes\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class UsagesRelationManager extends RelationManager
{
    protected static string $relationship = 'usages';

    protected static ?string $recordTitleAttribute = 'id';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('id')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('User'))
                    ->sortable()
                    ->searchable()
                    ->default(__('Guest')),
                Tables\Columns\TextColumn::make('order.tracking_number')
                    ->label(__('Order Tracking'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('discount_amount')
                    ->label(__('Discount (MAD)'))
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . ' MAD'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('Used At'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
            ])
            ->actions([
            ])
            ->bulkActions([
            ]);
    }
}
