<?php

namespace App\Filament\Staff\Resources\Users\Pages;

use App\Filament\Shared\Schemas\UserTabs;
use App\Filament\Staff\Resources\Users\UserResource;
use App\Filament\Staff\Support\TraineeScope;
use App\Models\Trainee;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Utilities\Get;

/**
 * Staff user list: Trainees and Mentors, plus a shortcut to assign a mentor.
 */
class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),

            // Mentors are limited to the selected trainee's department, not the manager's full scope.
            Action::make('assignMentor')
                ->label(__('Assign Mentor'))
                ->icon('heroicon-o-user-plus')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()?->hasRole(['Department Manager', 'Unit Head']) ?? false)
                ->form([
                    Select::make('trainee_id')
                        ->label(__('Select Trainee'))
                        ->options(fn () => TraineeScope::visibleTrainees(auth()->user())
                            ->orderBy('name')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->live()
                        ->required(),

                    Select::make('mentor_id')
                        ->label(__('Select Mentor'))
                        ->options(function (Get $get) {
                            $departmentId = Trainee::find($get('trainee_id'))?->department_id;

                            return User::role('Mentor')
                                ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
                                ->orderBy('name')
                                ->pluck('name', 'id');
                        })
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    Trainee::find($data['trainee_id'])?->update(['mentor_id' => $data['mentor_id']]);

                    Notification::make()
                        ->title(__('Mentor assigned successfully.'))
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getTabs(): array
    {
        return UserTabs::make(['trainees', 'mentors']);
    }
}
