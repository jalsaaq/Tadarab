<?php

namespace App\Filament\Staff\Resources\TrainingSchedules\Tables;

use App\Filament\Staff\Resources\TrainingSchedules\TrainingScheduleResource;
use App\Filament\Staff\Support\TraineeScope;
use App\Models\TrainingSchedule;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;

/**
 * Staff schedule table, filtered to one selected trainee.
 */
class TrainingSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('event_type')
                    ->label(__('Type'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Rotation' => 'info',
                        'Meeting' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('trainee.name')
                    ->label(__('Trainee'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('creator.name')
                    ->label(__('Created By'))
                    ->badge()
                    ->color(fn (TrainingSchedule $record): string => $record->wasCreatedByTrainee()
                        ? 'gray'
                        : 'primary')
                    ->description(fn (TrainingSchedule $record): string => $record->wasCreatedByTrainee()
                        ? __('Trainee Logged')
                        : __('Staff Assigned'))
                    ->placeholder(__('Unknown'))
                    ->toggleable(),

                TextColumn::make('department.name')
                    ->label(__('Department'))
                    ->searchable()
                    ->sortable()
                    ->limit(20),

                TextColumn::make('mentors.name')
                    ->label(__('Mentor'))
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('start_date')
                    ->label(__('Start Date'))
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label(__('End Date'))
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('time')
                    ->label(__('Time'))
                    ->time('h:i A')
                    ->placeholder(__('All-Day')),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Upcoming' => 'gray',
                        'Active' => 'success',
                        'Completed' => 'info',
                        default => 'gray',
                    }),
            ])
            ->filters([
                TraineeScope::selectFilter('trainee_id'),
            ], layout: FiltersLayout::AboveContent)
            ->deferFilters(false)
            ->recordActions([
                ViewAction::make()
                    ->modal()
                    ->slideOver(),

                EditAction::make()
                    ->modal()
                    ->slideOver()
                    ->visible(fn (): bool => TrainingScheduleResource::canCreate()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),
                ]),
            ]);
    }
}
