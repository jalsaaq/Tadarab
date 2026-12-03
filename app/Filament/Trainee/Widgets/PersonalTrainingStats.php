<?php

namespace App\Filament\Trainee\Widgets;

use App\Models\DailyLog;
use App\Models\TrainingPlan;
use App\Models\TrainingSchedule;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Trainee dashboard stats for approved hours, active schedules, and log count.
 */
class PersonalTrainingStats extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        $logsQuery = DailyLog::query()->where('user_id', $user->id);
        $schedulesQuery = TrainingSchedule::query()->where('status', 'Active');

        if ($user->trainee) {
            $schedulesQuery->where('trainee_id', $user->trainee->id);
        } else {
            $schedulesQuery->whereRaw('1 = 0');
        }

        $completedHours = (float) (clone $logsQuery)->where('status', 'approved')->sum('duration_hours');
        $totalRequiredHours = $user->trainee
            ? (TrainingPlan::query()->where('trainee_id', $user->trainee->id)->max('total_required_hours') ?? 200)
            : 200;

        $totalLogs = $logsQuery->count();
        $activeSchedules = $schedulesQuery->count();

        return [
            Stat::make(__('Total Training Hours'), "{$completedHours} / {$totalRequiredHours} " . __('hrs'))
                ->description(__('Approved hours logged toward target'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary'),

            Stat::make(__('Active Rotations & Sessions'), $activeSchedules)
                ->description(__('Current scheduled events'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning'),

            Stat::make(__('Total Daily Logs'), $totalLogs)
                ->description(__('Submitted progress entries'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}
