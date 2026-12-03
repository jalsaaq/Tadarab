<?php

namespace App\Filament\Staff\Widgets;

use App\Models\DailyLog;
use App\Models\Trainee;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Mentor/Supervisor stats for directly assigned trainees only.
 * Independent of the dashboard trainee filter. Dual-role users also see ManagerOverviewWidget.
 */
class MentorOverviewWidget extends BaseWidget
{
    protected static ?int $sort = -80;

    public static function canView(): bool
    {
        return auth()->user()?->hasAnyRole(['Mentor', 'Supervisor']) ?? false;
    }

    public function getHeading(): ?string
    {
        return __('My Mentorship Tasks');
    }

    // Do not use TraineeScope::visibleTrainees() — that helper is highest-privilege-wins
    // and would expand a dual-role Manager+Supervisor to the whole department.
    protected function getStats(): array
    {
        $userId = auth()->id();
        $user = auth()->user();

        $traineeIds = Trainee::query()
            ->where(function ($query) use ($user, $userId): void {
                if ($user?->hasRole('Mentor')) {
                    $query->orWhere('mentor_id', $userId);
                }

                if ($user?->hasRole('Supervisor')) {
                    $query->orWhere('supervisor_id', $userId);
                }
            })
            ->pluck('id');

        $pendingLogs = DailyLog::query()
            ->where('status', 'pending')
            ->whereHas('trainee', fn ($q) => $q->whereIn('id', $traineeIds))
            ->count();

        $myTraineesCount = $traineeIds->count();

        return [
            Stat::make(__('My Assigned Trainees'), $myTraineesCount)
                ->description(__('Directly assigned to you'))
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make(__('Pending Logs (My Mentees)'), $pendingLogs)
                ->description(__('Awaiting your approval'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
