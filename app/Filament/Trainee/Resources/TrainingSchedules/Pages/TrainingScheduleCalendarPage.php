<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules\Pages;

use App\Filament\Trainee\Resources\TrainingSchedules\TrainingScheduleResource;
use App\Filament\Trainee\Resources\TrainingSchedules\Widgets\TrainingScheduleCalendarWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Trainee calendar of their own rotations and sessions.
 */
class TrainingScheduleCalendarPage extends Page
{
    protected static string $resource = TrainingScheduleResource::class;

    protected string $view = 'filament.trainee.resources.training-schedules.pages.training-schedule-calendar-page';

    public function getTitle(): string | Htmlable
    {
        return __('My Schedule');
    }

    public function getHeading(): string | Htmlable
    {
        return __('My Schedule');
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('New Schedule'))
                ->icon('heroicon-m-plus')
                ->visible(fn (): bool => TrainingScheduleResource::canCreate()),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getFooterWidgets(): array
    {
        return [
            TrainingScheduleCalendarWidget::class,
        ];
    }

    public function getFooterWidgetsColumns(): int | array
    {
        return 1;
    }
}
