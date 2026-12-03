<?php

namespace App\Filament\Staff\Resources\TrainingPlans\Pages;

use App\Filament\Staff\Resources\TrainingPlans\TrainingPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/**
 * Staff list of training plans. Create is limited to Department Managers.
 */
class ListTrainingPlans extends ListRecords
{
    protected static string $resource = TrainingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),
        ];
    }
}
