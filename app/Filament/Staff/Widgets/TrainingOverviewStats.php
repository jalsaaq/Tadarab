<?php

namespace App\Filament\Staff\Widgets;

use App\Filament\Staff\Support\TraineeScope;
use App\Models\DailyLog;
use App\Models\TrainingSchedule;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Hour/log/schedule stats for the trainee currently selected on the Staff dashboard.
 */
class TrainingOverviewStats extends BaseWidget
{
    protected function getStats(): array
    {
        $trainee = TraineeScope::selectedTrainee(auth()->user());

        if (! $trainee) {
            return [
                Stat::make(__('Total Training Hours'), '0 ' . __('hrs'))
                    ->description(__('Please select a Trainee.'))
                    ->descriptionIcon('heroicon-m-information-circle')
                    ->color('primary'),

                Stat::make(__('Active Rotations & Sessions'), 0)
                    ->description(__('Please select a Trainee.'))
                    ->descriptionIcon('heroicon-m-information-circle')
                    ->color('warning'),

                Stat::make(__('Total Daily Logs'), 0)
                    ->description(__('Please select a Trainee.'))
                    ->descriptionIcon('heroicon-m-information-circle')
                    ->color('primary'),
            ];
        }

        $logsQuery = DailyLog::query()
            ->where('user_id', $trainee->user_id)
            ->where('status', 'approved');
        $schedulesQuery = TrainingSchedule::query()
            ->where('status', 'Active')
            ->where('trainee_id', $trainee->id);

        $totalHours = (float) $logsQuery->sum('duration_hours');
        $totalLogs = DailyLog::query()->where('user_id', $trainee->user_id)->count();
        $activeSchedules = $schedulesQuery->count();

        return [
            Stat::make(__('Total Training Hours'), $totalHours . ' ' . __('hrs'))
                ->description(__('Approved progress toward target'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary'),

            Stat::make(__('Active Rotations & Sessions'), $activeSchedules)
                ->description(__('Current scheduled events'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make(__('Total Daily Logs'), $totalLogs)
                ->description(__('Submitted progress entries'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
        ];
    }
}
