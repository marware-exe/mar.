<?php

namespace App\Filament\Resources\StockSubscriptions\Pages;

use App\Filament\Resources\StockSubscriptions\StockSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStockSubscriptions extends ListRecords
{
    protected static string $resource = StockSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
