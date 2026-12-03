<?php

namespace App\Filament\Staff\Widgets;

use App\Models\Department;
use App\Models\Trainee;
use App\Models\TrainingPlan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Department Manager roster of trainees and progress across the IT hierarchy.
 * Dates and required hours come from the trainee's home-department TrainingPlan.
 */
class DepartmentTraineesWidget extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = -70;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public function getHeading(): ?string
    {
        return __('Department Trainees');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $departmentIds = Department::rootAndDescendantIds();

                $query = Trainee::query()
                    ->with(['user', 'mentor', 'department', 'trainingPlans'])
                    ->withSum(
                        ['dailyLogs' => fn ($q) => $q->where('status', 'approved')],
                        'duration_hours',
                    );

                return $departmentIds !== []
                    ? $query->whereIn('department_id', $departmentIds)
                    : $query->whereRaw('1 = 0');
            })
            ->emptyStateHeading(fn () => Department::rootAndDescendantIds() !== []
                ? __('No trainees in your department yet')
                : __('Your account has no Managed Department set. Contact a System Administrator.'))
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('Trainee Name'))
                    ->state(fn (Trainee $record) => $record->user?->name ?? $record->name)
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label(__('Unit'))
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('mentor.name')
                    ->label(__('Assigned Mentor'))
                    ->badge()
                    ->color(fn (?string $state): string => $state ? 'primary' : 'warning')
                    ->formatStateUsing(fn (?string $state): string => $state ?? __('Unassigned')),

                Tables\Columns\TextColumn::make('program_start_date')
                    ->label(__('Program Start Date'))
                    ->state(fn (Trainee $record) => static::plan($record)?->program_start_date)
                    ->date(),

                Tables\Columns\TextColumn::make('program_end_date')
                    ->label(__('Program End Date'))
                    ->state(fn (Trainee $record) => static::plan($record)?->program_end_date)
                    ->date(),

                Tables\Columns\TextColumn::make('progress')
                    ->label(__('Progress'))
                    ->state(function (Trainee $record): string {
                        $total = static::plan($record)?->total_required_hours ?? 200;
                        $completed = (int) ($record->daily_logs_sum_duration_hours ?? 0);

                        return "{$completed} / {$total} " . __('hrs');
                    })
                    ->badge()
                    ->color('info'),
            ])
            ->paginated([10, 25, 50]);
    }

    protected static function plan(Trainee $trainee): ?TrainingPlan
    {
        return $trainee->trainingPlans
            ->firstWhere('department_id', $trainee->department_id)
            ?? $trainee->trainingPlans->first();
    }
}
