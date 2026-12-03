<?php

namespace App\Filament\Shared\Widgets;

use App\Models\Department;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

/**
 * Admin/Manager doughnut of approved training hours per unit. Shared by both panels.
 */
class DepartmentHoursChart extends ChartWidget
{
    protected static ?int $sort = -40;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole(['Super Admin', 'System Administrator', 'Department Manager']) ?? false;
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'إجمالي الساعات المعتمدة حسب الوحدة' : 'Approved Hours per Unit';
    }

    protected function getData(): array
    {
        $departmentIds = [
            ...Department::rootAndDescendantIds(),
            ...array_filter([Department::fallback()?->id]),
        ];

        $departments = Department::query()
            ->when(
                $departmentIds !== [],
                fn ($query) => $query->whereIn('id', $departmentIds),
            )
            ->withSum(['dailyLogs' => fn ($query) => $query->where('status', 'approved')], 'duration_hours')
            ->having('daily_logs_sum_duration_hours', '>', 0)
            ->orderByDesc('daily_logs_sum_duration_hours')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => app()->getLocale() === 'ar' ? 'الساعات المعتمدة' : 'Approved Hours',
                    'data' => $departments->pluck('daily_logs_sum_duration_hours'),
                    'backgroundColor' => [
                        '#005952',
                        '#148676',
                        '#C49A6C',
                        '#95cfc6',
                        '#115a53',
                        '#003b37',
                    ],
                    'borderWidth' => 0,
                    'hoverOffset' => 8,
                ],
            ],
            'labels' => $departments->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array | RawJs | null
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 16,
                    ],
                ],
            ],
            'cutout' => '58%',
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
        ];
    }
}
