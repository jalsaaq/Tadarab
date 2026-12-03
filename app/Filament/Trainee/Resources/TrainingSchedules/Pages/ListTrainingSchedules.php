<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules\Pages;

use App\Filament\Trainee\Resources\TrainingSchedules\TrainingScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/**
 * Trainee schedule table list (calendar is the resource index).
 */
class ListTrainingSchedules extends ListRecords
{
    protected static string $resource = TrainingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('New Schedule'))
                ->icon('heroicon-m-plus'),
        ];
    }
}
