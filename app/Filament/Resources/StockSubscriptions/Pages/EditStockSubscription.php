<?php

namespace App\Filament\Resources\StockSubscriptions\Pages;

use App\Filament\Resources\StockSubscriptions\StockSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStockSubscription extends EditRecord
{
    protected static string $resource = StockSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
