<?php

namespace App\Filament\Staff\Resources\TrainingSchedules\Schemas;

use App\Filament\Staff\Support\TraineeScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

/**
 * Shared schedule fields for Create, table Edit, and FullCalendar slide-overs.
 */
class TrainingScheduleForm
{
    /**
     * @return array<int, mixed>
     */
    public static function components(): array
    {
        return [
            Select::make('event_type')
                ->label(__('Event Type'))
                ->options([
                    'Rotation' => __('Department Rotation'),
                    'Meeting' => __('Mentor Meeting / Check-in'),
                ])
                ->default('Rotation')
                ->required()
                ->native(false),

            Select::make('trainee_id')
                ->label(__('Trainee'))
                ->options(fn (): array => TraineeScope::options())
                ->required()
                ->searchable()
                ->preload(),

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
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components(static::components());
    }
}
