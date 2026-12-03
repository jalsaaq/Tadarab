<?php

namespace App\Filament\Trainee\Resources\DailyLogs\Pages;

use App\Filament\Trainee\Resources\DailyLogs\DailyLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/**
 * Trainee list of their own daily logs.
 */
class ListDailyLogs extends ListRecords
{
    protected static string $resource = DailyLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
