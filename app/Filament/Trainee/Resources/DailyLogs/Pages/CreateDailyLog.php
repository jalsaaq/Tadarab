<?php

namespace App\Filament\Trainee\Resources\DailyLogs\Pages;

use App\Filament\Trainee\Resources\DailyLogs\DailyLogResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Trainee daily log create page.
 */
class CreateDailyLog extends CreateRecord
{
    protected static string $resource = DailyLogResource::class;
}
