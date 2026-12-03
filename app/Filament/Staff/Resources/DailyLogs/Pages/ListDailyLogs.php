<?php

namespace App\Filament\Staff\Resources\DailyLogs\Pages;

use App\Filament\Staff\Resources\DailyLogs\DailyLogResource;
use Filament\Resources\Pages\ListRecords;

/**
 * Staff list of daily logs pending review.
 */
class ListDailyLogs extends ListRecords
{
    protected static string $resource = DailyLogResource::class;
}
