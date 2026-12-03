<?php

namespace App\Filament\Shared\Widgets;

use App\Models\Department;
use Filament\Widgets\ChartWidget;

/**
 * Admin/Manager chart of trainee headcount across the IT department hierarchy.
 * Shared by both panels; only `canView()` differs.
 */
class TraineesPerUnitChart extends ChartWidget
{
    protected static ?int $sort = -50;

    public static function canView(): bool
    {
        return auth()->user()?->hasRole(['Super Admin', 'System Administrator', 'Department Manager']) ?? false;
    }

    public function getHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'المتدربون حسب الوحدة' : 'Trainees per Unit';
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
            ->withCount('homeTrainees')
            ->having('home_trainees_count', '>', 0)
            ->orderByDesc('home_trainees_count')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => app()->getLocale() === 'ar' ? 'المتدربون' : 'Trainees',
                    'data' => $departments->pluck('home_trainees_count'),
                    'backgroundColor' => [
                        '#005952',
                        '#148676',
                        '#C49A6C',
                        '#95cfc6',
                        '#115a53',
                        '#003b37',
                    ],
                ],
            ],
            'labels' => $departments->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
