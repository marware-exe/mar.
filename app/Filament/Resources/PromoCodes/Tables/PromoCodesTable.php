<?php

namespace App\Filament\Resources\PromoCodes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PromoCodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('code')->searchable()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('discount_percentage')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->sortable(),
                \Filament\Tables\Columns\TextColumn::make('used_count')->sortable(),
                \Filament\Tables\Columns\TextColumn::make('max_uses')->sortable(),
                \Filament\Tables\Columns\IconColumn::make('is_active')->boolean()->sortable(),
                \Filament\Tables\Columns\TextColumn::make('expires_at')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
