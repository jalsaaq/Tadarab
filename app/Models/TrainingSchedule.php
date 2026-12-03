<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A scheduled training event (rotation, session, or mentor meeting).
 *
 * @property int $id
 * @property int $trainee_id
 * @property int|null $department_id
 * @property int|null $created_by
 * @property string|null $event_type
 */
class TrainingSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainee_id',
        'department_id',
        'start_date',
        'end_date',
        'time',
        'event_type',
        'objectives',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function trainee(): BelongsTo
    {
        return $this->belongsTo(Trainee::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mentor_training_schedule', 'training_schedule_id', 'mentor_id');
    }

    /** True when the trainee logged this event themselves (created_by matches their user id). */
    public function wasCreatedByTrainee(): bool
    {
        if (! $this->created_by) {
            return false;
        }

        $traineeUserId = $this->trainee?->user_id;

        return $traineeUserId !== null && (int) $this->created_by === (int) $traineeUserId;
    }
}
