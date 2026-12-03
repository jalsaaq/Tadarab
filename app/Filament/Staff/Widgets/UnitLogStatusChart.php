<?php

namespace App\Filament\Staff\Widgets;

use App\Models\DailyLog;
use Filament\Widgets\ChartWidget;

/**
 * Unit Head doughnut of pending/approved/rejected daily logs for their assigned unit.
 */
class UnitLogStatusChart extends ChartWidget
{
    protected static ?int $sort = -50;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('Unit Head') ?? false;
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'حالة السجلات اليومية للوحدة' : 'Unit Daily Log Status';
    }

    protected function getData(): array
    {
        $departmentId = auth()->user()?->department_id;

        $counts = DailyLog::query()
            ->when(
                $departmentId,
                fn ($query) => $query->where('department_id', $departmentId),
                fn ($query) => $query->whereRaw('1 = 0'),
            )
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'data' => [
                        $counts->get('pending', 0),
                        $counts->get('approved', 0),
                        $counts->get('rejected', 0),
                    ],
                    'backgroundColor' => ['#C49A6C', '#005952', '#b91c1c'],
                ],
            ],
            'labels' => [__('Pending'), __('Approved'), __('Rejected')],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
