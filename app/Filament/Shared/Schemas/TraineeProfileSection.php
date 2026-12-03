<?php

namespace App\Filament\Shared\Schemas;

use App\Models\Department;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

/**
 * Trainee profile fields nested in the UserResource form via `trainee` hasOne.
 */
class TraineeProfileSection
{
    /**
     * @param  bool  $forceVisible  Always show the section (Staff Trainee form has no role picker).
     */
    public static function make(bool $forceVisible = false): Group
    {
        return Group::make([
            Section::make(__('Trainee Profile'))
                ->description(__('Only applies to users with the Trainee role.'))
                ->schema([
                    TextInput::make('university_id')
                        ->label(__('University id'))
                        ->maxLength(255),
                    TextInput::make('major')
                        ->label(__('Major'))
                        ->maxLength(255),
                    Select::make('status')
                        ->label(__('Status'))
                        ->options([
                            'Pending' => __('Pending'),
                            'Active' => __('Active'),
                            'Completed' => __('Completed'),
                            'On Hold' => __('On Hold'),
                        ])
                        ->default('Pending'),
                    // Do not use ->relationship('department') because of a name collision with the legacy string column.
                    Select::make('department_id')
                        ->label(__('Department'))
                        ->options(fn (): array => Department::query()->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->live()
                        ->required(),
                ])->columns(2),

            Section::make(__('Department Assignment'))
                ->schema([
                    Select::make('supervisor_id')
                        ->label(__('Supervisor'))
                        ->relationship('supervisor', 'name', fn ($query) => $query->role('Supervisor'))
                        ->searchable()
                        ->preload(),
                    // Mentors are limited to the department selected above.
                    Select::make('mentor_id')
                        ->label(__('Mentor'))
                        ->relationship(
                            'mentor',
                            'name',
                            fn ($query, Get $get) => $query->role('Mentor')
                                ->when($get('department_id'), fn ($q, $departmentId) => $q->where('department_id', $departmentId)),
                        )
                        ->searchable()
                        ->preload(),
                ])->columns(2),

            Section::make(__('Official Documents'))
                ->schema([
                    FileUpload::make('placement_letter')
                        ->label(__('University Letter'))
                        ->acceptedFileTypes(['application/pdf'])
                        ->directory('trainee-documents')
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable(),
                    FileUpload::make('cv_document')
                        ->label(__('CV'))
                        ->acceptedFileTypes(['application/pdf'])
                        ->directory('trainee-documents')
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable(),
                    FileUpload::make('acceptance_letter')
                        ->label(__('Acceptance Letter'))
                        ->acceptedFileTypes(['application/pdf'])
                        ->directory('trainee-documents')
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable(),
                    FileUpload::make('starting_form')
                        ->label(__('Starting Form'))
                        ->acceptedFileTypes(['application/pdf'])
                        ->directory('trainee-documents')
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable(),
                    FileUpload::make('training_plan')
                        ->label(__('Approved Training Plan'))
                        ->acceptedFileTypes(['application/pdf'])
                        ->directory('trainee-documents')
                        ->preserveFilenames()
                        ->downloadable()
                        ->openable(),
                ])->columns(2),
        ])
            ->relationship('trainee')
            ->visible(fn (Get $get, ?Model $record): bool => $forceVisible || static::isTraineeContext($get, $record))
            ->dehydrated(fn (Get $get, ?Model $record): bool => $forceVisible || static::isTraineeContext($get, $record));
    }

    protected static function isTraineeContext(Get $get, ?Model $record): bool
    {
        if ($record && method_exists($record, 'hasRole') && $record->hasRole('Trainee')) {
            return true;
        }

        $selectedRoleIds = $get('roles') ?? [];

        if (empty($selectedRoleIds)) {
            return false;
        }

        $traineeRoleId = Role::where('name', 'Trainee')->value('id');

        return $traineeRoleId && in_array($traineeRoleId, $selectedRoleIds);
    }
}
