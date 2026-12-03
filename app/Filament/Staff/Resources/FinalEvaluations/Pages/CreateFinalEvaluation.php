<?php

namespace App\Filament\Staff\Resources\FinalEvaluations\Pages;

use App\Filament\Staff\Resources\FinalEvaluations\FinalEvaluationResource;
use App\Models\FinalEvaluation;
use Filament\Resources\Pages\CreateRecord;

/**
 * Creates a final evaluation. Manager submissions skip pending_manager and are approved immediately.
 */
class CreateFinalEvaluation extends CreateRecord
{
    protected static string $resource = FinalEvaluationResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->hasRole('Department Manager')) {
            $data['manager_id'] = auth()->id();
            $data['status'] = FinalEvaluation::STATUS_APPROVED;
        }

        return $data;
    }
}
