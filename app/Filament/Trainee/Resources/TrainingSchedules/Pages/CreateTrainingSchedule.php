<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules\Pages;

use App\Filament\Trainee\Resources\TrainingSchedules\TrainingScheduleResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Creates a trainee-logged schedule event; trainee_id is the trainees PK, not users.id.
 */
class CreateTrainingSchedule extends CreateRecord
{
    protected static string $resource = TrainingScheduleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        // trainee_id is the trainees.id PK — never the users.id (auth()->id()).
        $data['trainee_id'] = auth()->user()?->trainee?->id;

        return $data;
    }
}
