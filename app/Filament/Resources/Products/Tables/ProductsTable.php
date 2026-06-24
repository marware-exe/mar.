<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('media')
                    ->label(__('Photo'))
                    ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('gallery'))
                    ->circular(false)
                    ->width(56)
                    ->height(56),

                TextColumn::make('name')
                    ->label(__('Product'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->brand),

                TextColumn::make('sellerProfile.store_name')
                    ->label(__('Seller'))
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('category.name')
                    ->label(__('Category'))
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('price')
                    ->label(__('Price (MAD)'))
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . ' MAD')
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->description(fn ($record) => $record->compare_at_price
                        ? 'Was: ' . number_format($record->compare_at_price, 2) . ' MAD'
                        : null
                    ),

                TextColumn::make('stock')
                    ->label(__('Stock'))
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state === 0  => 'danger',
                        $state <= 5   => 'warning',
                        default       => 'success',
                    }),

                TextColumn::make('pending_stock_subscriptions_count')
                    ->counts('pendingStockSubscriptions')
                    ->label(__('Subscribers'))
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state . ' ' . __('waiting'))
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'gray'),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean()
                    ->trueIcon('heroicon-m-check-circle')
                    ->falseIcon('heroicon-m-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                IconColumn::make('is_featured')
                    ->label(__('Featured'))
                    ->boolean()
                    ->trueIcon('heroicon-m-star')
                    ->falseIcon('heroicon-m-star')
                    ->trueColor('warning')
                    ->falseColor('gray'),

                TextColumn::make('created_at')
                    ->label(__('Added'))
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label(__('Category')),

                SelectFilter::make('sellerProfile')
                    ->relationship('sellerProfile', 'store_name')
                    ->label(__('Seller')),

                TernaryFilter::make('is_active')
                    ->label(__('Active')),

                TernaryFilter::make('is_featured')
                    ->label(__('Featured')),
            ])
            ->recordActions([
                EditAction::make()->icon('heroicon-m-pencil-square'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon('heroicon-o-tag')
            ->emptyStateHeading('No products found')
            ->emptyStateDescription('Products added by sellers will appear here.');
    }
}
