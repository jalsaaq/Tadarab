<?php

namespace App\Filament\Trainee\Widgets;

use App\Models\DailyLog;
use App\Models\TrainingPlan;
use Filament\Widgets\ChartWidget;

/**
 * Trainee doughnut of completed vs remaining hours against the program target.
 */
class PersonalProgressChart extends ChartWidget
{
    protected static ?int $sort = -40;

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'تقدمي الشخصي' : 'My Progress';
    }

    protected function getData(): array
    {
        $user = auth()->user();

        $totalRequiredHours = $user->trainee
            ? (TrainingPlan::query()->where('trainee_id', $user->trainee->id)->max('total_required_hours') ?? 200)
            : 200;

        $completedHours = (float) DailyLog::query()
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('duration_hours');

        $completedHours = min($completedHours, $totalRequiredHours);
        $remainingHours = max($totalRequiredHours - $completedHours, 0);

        return [
            'datasets' => [
                [
                    'data' => [$completedHours, $remainingHours],
                    'backgroundColor' => ['#005952', '#e6efee'],
                ],
            ],
            'labels' => [__('Completed Hours'), __('Remaining Hours')],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
