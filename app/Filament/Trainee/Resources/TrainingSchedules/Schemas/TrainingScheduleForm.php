<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

/**
 * Trainee schedule form. trainee_id is set on create from the authenticated profile.
 */
class TrainingScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('event_type')
                    ->label(__('Event Type'))
                    ->options([
                        'Rotation' => __('Department Rotation'),
                        'Meeting' => __('Mentor Meeting / Check-in'),
                    ])
                    ->default('Rotation')
                    ->required()
                    ->native(false),

                Select::make('department_id')
                    ->relationship('department', 'name')
                    ->label(__('Department'))
                    ->required()
                    ->searchable()
                    ->preload(),

                Select::make('mentors')
                    ->relationship('mentors', 'name')
                    ->multiple()
                    ->label(__('Assigned Mentor(s)'))
                    ->required()
                    ->searchable()
                    ->preload(),

                DatePicker::make('start_date')
                    ->label(__('Start Date'))
                    ->required(),

                DatePicker::make('end_date')
                    ->label(__('End Date'))
                    ->required()
                    ->afterOrEqual('start_date'),

                TimePicker::make('time')
                    ->label(__('Optional Meeting Time (e.g. 10:00 AM)'))
                    ->seconds(false)
                    ->nullable(),

                Select::make('status')
                    ->label(__('Status'))
                    ->options([
                        'Upcoming' => __('Upcoming'),
                        'Active' => __('Active'),
                        'Completed' => __('Completed'),
                    ])
                    ->default('Active')
                    ->required(),

                Textarea::make('objectives')
                    ->label(__('Objectives / Notes'))
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
