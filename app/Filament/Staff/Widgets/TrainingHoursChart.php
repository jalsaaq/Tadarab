<?php

namespace App\Filament\Staff\Widgets;

use App\Filament\Staff\Support\TraineeScope;
use App\Models\DailyLog;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

/**
 * Top departments by hours for the trainee currently selected on the Staff dashboard.
 */
class TrainingHoursChart extends ChartWidget
{
    protected static ?int $sort = 3;

    public function getHeading(): ?string
    {
        if (! TraineeScope::selectedTraineeId(auth()->user())) {
            return __('Please select a Trainee.');
        }

        return app()->getLocale() === 'ar'
            ? 'أعلى 5 أقسام حسب ساعات التدريب'
            : 'Top 5 Departments by Training Hours';
    }

    protected function getData(): array
    {
        $trainee = TraineeScope::selectedTrainee(auth()->user());

        if (! $trainee) {
            return [
                'datasets' => [
                    [
                        'label' => app()->getLocale() === 'ar' ? 'إجمالي الساعات' : 'Total Hours',
                        'data' => [],
                        'backgroundColor' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        $data = DailyLog::query()
            ->where('user_id', $trainee->user_id)
            ->selectRaw('department_name, SUM(duration_hours) as total_hours')
            ->groupBy('department_name')
            ->orderByDesc('total_hours')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => app()->getLocale() === 'ar' ? 'إجمالي الساعات' : 'Total Hours',
                    'data' => $data->pluck('total_hours'),
                    'backgroundColor' => [
                        '#005952',
                        '#148676',
                        '#C49A6C',
                        '#95cfc6',
                        '#115a53',
                    ],
                    'borderRadius' => 10,
                    'borderSkipped' => false,
                    'maxBarThickness' => 36,
                ],
            ],
            'labels' => $data->pluck('department_name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array | RawJs | null
    {
        return [
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => ['grid' => ['display' => false]],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }
}
