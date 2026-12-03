<?php

namespace App\Filament\Staff\Widgets;

use App\Models\DailyLog;
use App\Models\Department;
use App\Models\Trainee;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Department-wide Staff dashboard stats across the full IT hierarchy.
 * Independent of the trainee filter; dual-role users also see MentorOverviewWidget.
 */
class ManagerOverviewWidget extends BaseWidget
{
    protected static ?int $sort = -90;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public function getHeading(): ?string
    {
        return __('Department Overview');
    }

    protected function getStats(): array
    {
        $departmentIds = Department::rootAndDescendantIds();

        if ($departmentIds === []) {
            return [
                Stat::make(__('Total Active Trainees'), 0)->color('primary'),
                Stat::make(__('Unassigned Trainees'), 0)->color('warning'),
                Stat::make(__('Pending Logs (Department-wide)'), 0)->color('info'),
            ];
        }

        $departmentTrainees = Trainee::query()->whereIn('department_id', $departmentIds);

        $activeTrainees = (clone $departmentTrainees)->where('status', 'Active')->count();
        $unassignedTrainees = (clone $departmentTrainees)->whereNull('mentor_id')->count();

        $pendingLogs = DailyLog::query()
            ->where('status', 'pending')
            ->whereHas('trainee', fn ($q) => $q->whereIn('department_id', $departmentIds))
            ->count();

        return [
            Stat::make(__('Total Active Trainees'), $activeTrainees)
                ->description(__('Currently active across IT units'))
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make(__('Unassigned Trainees'), $unassignedTrainees)
                ->description(__('Not yet assigned to a Mentor'))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),

            Stat::make(__('Pending Logs (Department-wide)'), $pendingLogs)
                ->description(__('Awaiting Mentor approval'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
        ];
    }
}
