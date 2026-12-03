<?php

namespace App\Filament\Staff\Resources\FinalEvaluations\Pages;

use App\Filament\Staff\Resources\FinalEvaluations\FinalEvaluationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/**
 * Staff list of final evaluations.
 */
class ListFinalEvaluations extends ListRecords
{
    protected static string $resource = FinalEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('New Evaluation')),
        ];
    }
}
