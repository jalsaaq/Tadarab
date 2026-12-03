<?php

namespace App\Filament\Staff\Resources\TrainingPlans\Tables;

use App\Filament\Staff\Support\TraineeScope;
use App\Models\TrainingPlan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;

/**
 * Training plan table, filtered to one selected trainee.
 */
class TrainingPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('trainee.name')
                    ->label(__('Trainee'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('department.name')
                    ->label(__('Department'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('planned_hours')
                    ->label(__('Planned hours'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('completed_hours')
                    ->label(__('Completed Hours'))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('progress')
                    ->label(__('Progress'))
                    ->state(function (TrainingPlan $record): string {
                        $total = $record->total_required_hours ?: $record->planned_hours ?: 200;

                        return "{$record->completed_hours} / {$total} " . __('hours');
                    })
                    ->badge()
                    ->color('info'),
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->emptyStateHeading(fn () => TraineeScope::selectedTraineeId(auth()->user())
                ? __('No training plans found')
                : __('Please select a Trainee.'))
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
                    ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),

                DeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false),
                ]),
            ]);
    }
}
