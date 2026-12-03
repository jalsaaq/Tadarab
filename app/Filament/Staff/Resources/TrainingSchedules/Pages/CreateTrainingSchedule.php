<?php

namespace App\Filament\Staff\Resources\TrainingSchedules\Pages;

use App\Filament\Staff\Resources\TrainingSchedules\TrainingScheduleResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Staff schedule create page. Stamps created_by with the acting user.
 */
class CreateTrainingSchedule extends CreateRecord
{
    protected static string $resource = TrainingScheduleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}
