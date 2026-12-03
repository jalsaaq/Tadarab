<?php

namespace App\Filament\Staff\Resources\Users\Pages;

use App\Filament\Staff\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

/**
 * Staff Trainee edit page. Delete is limited to Department Managers on Trainee accounts.
 */
class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (User $record): bool => (auth()->user()?->hasRole('Department Manager') ?? false)
                    && $record->hasRole('Trainee')),
        ];
    }
}
