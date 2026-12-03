<?php

namespace App\Filament\Staff\Pages;

use App\Filament\Shared\Widgets\DepartmentHoursChart;
use App\Filament\Shared\Widgets\TraineesPerUnitChart;
use App\Filament\Staff\Widgets\DepartmentTraineesWidget;
use App\Filament\Staff\Widgets\ManagerOverviewWidget;
use App\Filament\Staff\Widgets\MentorOverviewWidget;
use App\Filament\Staff\Widgets\RecentDailyLogs;
use App\Filament\Staff\Widgets\TraineeFilterWidget;
use App\Filament\Staff\Widgets\TrainingHoursChart;
use App\Filament\Staff\Widgets\TrainingOverviewStats;
use App\Filament\Staff\Widgets\UnitLogStatusChart;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Staff dashboard grouped by role. Section visibility is cosmetic; each widget's
 * `canView()` remains the access check.
 */
class Dashboard extends BaseDashboard
{
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Department Manager Overview'))
                    ->description(__('Department-wide visibility across the entire IT hierarchy.'))
                    ->visible(fn (): bool => auth()->user()?->hasRole('Department Manager') ?? false)
                    ->columns(2)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents([
                        ManagerOverviewWidget::class,
                        TraineesPerUnitChart::class,
                        DepartmentHoursChart::class,
                        DepartmentTraineesWidget::class,
                    ])),

                Section::make(__('Unit Overview'))
                    ->description(__('Daily log status across your assigned unit.'))
                    ->visible(fn (): bool => auth()->user()?->hasRole('Unit Head') ?? false)
                    ->columns(1)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents([
                        UnitLogStatusChart::class,
                    ])),

                Section::make(__('Direct Supervisor Overview'))
                    ->description(__('Trainees directly assigned to you as a Mentor or Supervisor.'))
                    ->visible(fn (): bool => auth()->user()?->hasAnyRole(['Supervisor', 'Mentor']) ?? false)
                    ->columns(1)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents([
                        MentorOverviewWidget::class,
                    ])),

                Section::make(__('Selected Trainee Data'))
                    ->description(__('Pick a Trainee below to drill into their individual progress.'))
                    ->columns(1)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents([
                        TraineeFilterWidget::class,
                        TrainingOverviewStats::class,
                        RecentDailyLogs::class,
                        TrainingHoursChart::class,
                    ])),
            ]);
    }
}
