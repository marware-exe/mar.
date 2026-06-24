<?php

namespace App\Filament\Seller\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('Order #'))
                    ->prefix('#')
                    ->sortable()
                    ->weight('bold')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label(__('Customer'))
                    ->default('Guest')
                    ->searchable()
                    ->icon('heroicon-m-user-circle')
                    ->description(fn ($record) => $record->guest_email ?? $record->user?->email),

                TextColumn::make('seller_total')
                    ->label(__('Total (MAD)'))
                    ->state(function ($record) {
                        $sellerProfileId = auth()->user()->sellerProfile?->id;
                        return $record->items()
                            ->whereHas('product', fn($q) => $q->where('seller_profile_id', $sellerProfileId))
                            ->get()
                            ->sum(fn($item) => $item->quantity * $item->price);
                    })
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . ' MAD')
                    ->sortable(false)
                    ->weight('bold')
                    ->color('success'),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Order Placed'      => 'info',
                        'Processing'        => 'warning',
                        'Shipped'           => 'primary',
                        'Out for Delivery'  => 'warning',
                        'Delivered'         => 'success',
                        default             => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'Order Placed'     => 'heroicon-m-shopping-cart',
                        'Processing'       => 'heroicon-m-cog-6-tooth',
                        'Shipped'          => 'heroicon-m-truck',
                        'Out for Delivery' => 'heroicon-m-map-pin',
                        'Delivered'        => 'heroicon-m-check-circle',
                        default            => 'heroicon-m-clock',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label(__('Payment'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid'    => 'success',
                        'pending' => 'warning',
                        'failed'  => 'danger',
                        default   => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('tracking_number')
                    ->label(__('Tracking #'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Tracking number copied!')
                    ->icon('heroicon-m-identification'),

                TextColumn::make('created_at')
                    ->label(__('Ordered On'))
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->since()
                    ->description(fn ($record) => $record->created_at->format('d/m/Y')),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Order Placed'     => 'Order Placed',
                        'Processing'       => 'Processing',
                        'Shipped'          => 'Shipped',
                        'Out for Delivery' => 'Out for Delivery',
                        'Delivered'        => 'Delivered',
                    ]),

                SelectFilter::make('payment_status')
                    ->label(__('Payment Status'))
                    ->options([
                        'pending' => 'Pending',
                        'paid'    => 'Paid',
                        'failed'  => 'Failed',
                    ]),
            ])
            ->recordActions([
                EditAction::make()->icon('heroicon-m-pencil-square'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateIcon('heroicon-o-shopping-bag')
            ->emptyStateHeading('No orders yet')
            ->emptyStateDescription('Orders from customers will appear here.');
    }
}
