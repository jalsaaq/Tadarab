<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Eloquent model for the `department_trainee` pivot, managed as its own resource.
 * Complements Trainee::assignedDepartments() and Department::assignedTrainees().
 *
 * @property int $id
 * @property int $department_id
 * @property int $trainee_id
 * @property int|null $planned_hours
 */
class TrainingPlan extends Model
{
    protected $table = 'department_trainee';

    protected $fillable = [
        'department_id',
        'trainee_id',
        'planned_hours',
        'program_start_date',
        'program_end_date',
        'total_required_hours',
        'duration_weeks',
    ];

    protected $casts = [
        'program_start_date' => 'date',
        'program_end_date' => 'date',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function trainee(): BelongsTo
    {
        return $this->belongsTo(Trainee::class);
    }

    /**
     * Sum of this trainee's approved daily-log hours in this plan's department.
     * Not a stored column; uses the withCompletedHours() subquery when present
     * so list views do not N+1.
     */
    public function getCompletedHoursAttribute(?string $value): float
    {
        if ($value !== null) {
            return (float) $value;
        }

        $userId = $this->trainee?->user_id;

        if (! $userId) {
            return 0.0;
        }

        return (float) DailyLog::query()
            ->where('user_id', $userId)
            ->where('department_id', $this->department_id)
            ->where('status', 'approved')
            ->sum('duration_hours');
    }

    /** Adds a correlated `completed_hours` subquery for table/list loads. */
    public function scopeWithCompletedHours(Builder $query): Builder
    {
        return $query->addSelect([
            'completed_hours' => DailyLog::query()
                ->selectRaw('COALESCE(SUM(daily_logs.duration_hours), 0)')
                ->join('trainees', 'trainees.user_id', '=', 'daily_logs.user_id')
                ->whereColumn('trainees.id', 'department_trainee.trainee_id')
                ->whereColumn('daily_logs.department_id', 'department_trainee.department_id')
                ->where('daily_logs.status', 'approved'),
        ]);
    }
}
