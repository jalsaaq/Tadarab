<?php

namespace App\Filament\Staff\Resources\TrainingPlans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

/**
 * Training plan hours, dates, and duration for a trainee in one department.
 */
class TrainingPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('trainee_id')
                    ->label(__('Trainee'))
                    ->relationship('trainee', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('department_id')
                    ->label(__('Department'))
                    ->relationship('department', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('planned_hours')
                    ->label(__('Planned hours'))
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                DatePicker::make('program_start_date')
                    ->label(__('Program Start Date')),
                DatePicker::make('program_end_date')
                    ->label(__('Program End Date'))
                    ->afterOrEqual('program_start_date'),
                TextInput::make('total_required_hours')
                    ->label(__('Total Required Hours'))
                    ->numeric()
                    ->minValue(0)
                    ->default(200)
                    ->required(),
                TextInput::make('duration_weeks')
                    ->label(__('Duration (Weeks)'))
                    ->numeric()
                    ->minValue(0)
                    ->default(8)
                    ->required(),
            ]);
    }
}
