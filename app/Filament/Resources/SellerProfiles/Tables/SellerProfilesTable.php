<?php

namespace App\Filament\Resources\SellerProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
<<<<<<< HEAD
=======
use Filament\Tables\Filters\SelectFilter;
>>>>>>> fb37c74 (Fix)
use Filament\Tables\Table;

class SellerProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
<<<<<<< HEAD
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('store_name')
                    ->searchable(),
                TextColumn::make('store_slug')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
=======
                TextColumn::make('user.name')
                    ->label('Owner Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->user?->email)
                    ->icon('heroicon-m-user'),

                TextColumn::make('store_name')
                    ->label('Store Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('store_slug')
                    ->label('Store URL')
                    ->searchable()
                    ->prefix('/store/')
                    ->color('gray'),

                TextColumn::make('status')
                    ->label('Status')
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
                    ->label('Applied On')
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
>>>>>>> fb37c74 (Fix)
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
<<<<<<< HEAD
            ]);
=======
            ])
            ->emptyStateIcon('heroicon-o-building-storefront')
            ->emptyStateHeading('No seller applications')
            ->emptyStateDescription('New seller registrations will appear here for review.');
>>>>>>> fb37c74 (Fix)
    }
}
