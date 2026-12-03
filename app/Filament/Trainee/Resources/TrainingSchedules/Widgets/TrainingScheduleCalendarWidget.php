<?php

namespace App\Filament\Trainee\Resources\TrainingSchedules\Widgets;

use App\Models\TrainingSchedule;
use Carbon\Carbon;
use Saade\FilamentFullCalendar\Data\EventData;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

/**
 * Read-only FullCalendar of the authenticated trainee's rotations and sessions.
 */
class TrainingScheduleCalendarWidget extends FullCalendarWidget
{
    protected static bool $isDiscovered = false;

    protected function headerActions(): array
    {
        return [];
    }

    protected function modalActions(): array
    {
        return [];
    }

    public function config(): array
    {
        return [
            'initialView' => 'timeGridWeek',
            'headerToolbar' => [
                'left' => 'prev,next today',
                'center' => 'title',
                'right' => 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
            ],
            'firstDay' => 0, // Sunday — start of the work week
            'height' => 'auto',
            'nowIndicator' => true,
            'navLinks' => true,
            'slotMinTime' => '08:00:00',
            'slotMaxTime' => '17:00:00',
        ];
    }

    /**
     * FullCalendar calls this on prev/next and view switches.
     *
     * @param  array{start: string, end: string, timezone: string}  $info
     */
    public function fetchEvents(array $info): array
    {
        $traineeId = auth()->user()?->trainee?->id;

        if (! $traineeId) {
            return [];
        }

        $rangeStart = Carbon::parse($info['start'])->startOfDay();
        $rangeEnd = Carbon::parse($info['end'])->endOfDay();

        return TrainingSchedule::query()
            ->with(['department', 'mentors'])
            ->where('trainee_id', $traineeId)
            ->where('start_date', '<=', $rangeEnd->toDateString())
            ->where('end_date', '>=', $rangeStart->toDateString())
            ->get()
            ->map(fn (TrainingSchedule $schedule): array => $this->mapScheduleToEvent($schedule)->toArray())
            ->values()
            ->all();
    }

    /**
     * Clicks are a no-op: trainees have no edit route for schedule records.
     */
    public function onEventClick(array $event): void
    {
        //
    }

    /**
     * Block date-select create modal — schedules are created via New Schedule.
     */
    public function onDateSelect(string $start, ?string $end, bool $allDay, ?array $view, ?array $resource): void
    {
        //
    }

    protected function mapScheduleToEvent(TrainingSchedule $schedule): EventData
    {
        $isRotation = $schedule->event_type === 'Rotation';
        $color = $isRotation ? '#C49A6C' : '#005952';
        $department = $schedule->department?->name ?? __('Unassigned');
        $mentors = $schedule->mentors->pluck('name')->filter()->join(', ') ?: __('Unassigned');
        $typeLabel = $isRotation ? __('Rotation') : __('Session');

        $event = EventData::make()
            ->id($schedule->getKey())
            ->title("{$typeLabel}: {$department}")
            ->backgroundColor($color)
            ->borderColor($color)
            ->textColor('#ffffff')
            ->extendedProps([
                'event_type' => $schedule->event_type,
                'mentors' => $mentors,
                'objectives' => $schedule->objectives,
            ]);

        if ($isRotation) {
            // FullCalendar end is exclusive for all-day events.
            return $event
                ->allDay()
                ->start(Carbon::parse($schedule->start_date)->toDateString())
                ->end(Carbon::parse($schedule->end_date)->addDay()->toDateString());
        }

        // Sessions: timed when a time exists, otherwise all-day on start_date.
        if (filled($schedule->time)) {
            $start = Carbon::parse($schedule->start_date)->setTimeFrom(Carbon::parse($schedule->time));

            return $event
                ->start($start->toIso8601String())
                ->end($start->copy()->addHour()->toIso8601String());
        }

        return $event
            ->allDay()
            ->start(Carbon::parse($schedule->start_date)->toDateString())
            ->end(Carbon::parse($schedule->start_date)->addDay()->toDateString());
    }
}
