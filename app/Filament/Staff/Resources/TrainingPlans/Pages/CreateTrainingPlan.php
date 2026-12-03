<?php

namespace App\Filament\Staff\Resources\TrainingPlans\Pages;

use App\Filament\Staff\Resources\TrainingPlans\TrainingPlanResource;
use Filament\Resources\Pages\CreateRecord;

/**
 * Creates a training plan for a trainee in one department.
 */
class CreateTrainingPlan extends CreateRecord
{
    protected static string $resource = TrainingPlanResource::class;
}
