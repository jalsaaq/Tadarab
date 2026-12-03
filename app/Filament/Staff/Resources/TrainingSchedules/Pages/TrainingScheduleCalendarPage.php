<?php

namespace App\Filament\Staff\Resources\TrainingSchedules\Pages;

use App\Filament\Staff\Resources\TrainingSchedules\TrainingScheduleResource;
use App\Filament\Staff\Resources\TrainingSchedules\Widgets\TrainingScheduleCalendarWidget;
use App\Filament\Staff\Support\TraineeScope;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Staff calendar page for a selected trainee's schedule.
 */
class TrainingScheduleCalendarPage extends Page
{
    protected static string $resource = TrainingScheduleResource::class;

    protected string $view = 'filament.staff.resources.training-schedules.pages.training-schedule-calendar-page';

    public function getTitle(): string | Htmlable
    {
        return __('Training Schedules');
    }

    public function getHeading(): string | Htmlable
    {
        return __('Training Schedules');
    }

    public function getBreadcrumbs(): array
    {
        return [
            url('/staff/training-schedules') => __('Training Schedules'),
            '' => __('Calendar'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            TraineeScope::selectTraineeAction(),

            Action::make('create')
                ->label(__('New Schedule'))
                ->icon('heroicon-m-plus')
                ->url(static::getResource()::getUrl('create'))
                ->color('primary')
                ->visible(fn (): bool => TrainingScheduleResource::canCreate()),
        ];
    }

    /**
     * Footer so the page legend / empty-state renders above the calendar.
     *
     * @return array<class-string>
     */
    protected function getFooterWidgets(): array
    {
        if (! TraineeScope::selectedTraineeId(auth()->user())) {
            return [];
        }

        return [
            TrainingScheduleCalendarWidget::class,
        ];
    }

    public function getFooterWidgetsColumns(): int | array
    {
        return 1;
    }

    public function hasTraineeSelected(): bool
    {
        return (bool) TraineeScope::selectedTraineeId(auth()->user());
    }
}
