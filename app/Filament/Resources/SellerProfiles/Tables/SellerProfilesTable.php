<?php

namespace App\Filament\Resources\SellerProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SellerProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label(__('Owner Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->user?->email)
                    ->icon('heroicon-m-user'),

                TextColumn::make('store_name')
                    ->label(__('Store Name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('store_slug')
                    ->label(__('Store URL'))
                    ->searchable()
                    ->prefix('/store/')
                    ->color('gray'),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending'  => 'warning',
                        'rejected' => 'danger',
                        default    => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'approved' => 'heroicon-m-check-circle',
                        'pending'  => 'heroicon-m-clock',
                        'rejected' => 'heroicon-m-x-circle',
                        default    => 'heroicon-m-question-mark-circle',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Applied On'))
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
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
            ->emptyStateIcon('heroicon-o-building-storefront')
            ->emptyStateHeading('No seller applications')
            ->emptyStateDescription('New seller registrations will appear here for review.');
    }
}
