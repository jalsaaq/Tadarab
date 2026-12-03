<?php

namespace App\Filament\Staff\Resources\Users\Pages;

use App\Filament\Staff\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

/**
     * Creates Trainee accounts from the Staff panel. Sets Approved and assigns
     * the Trainee role because this form has no role/approval fields.
     */
class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['approval_status'] = 'Approved';

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->assignRole('Trainee');
    }
}
