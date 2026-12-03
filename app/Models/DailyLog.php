<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A trainee's daily training entry. Status is pending until a Mentor reviews it.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $department_id
 * @property string $status
 * @property float|null $duration_hours
 */
class DailyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'week_number',
        'log_date',
        'department_id',
        'training_content',
        'activities_outputs',
        'session_time',
        'duration_hours',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function trainee()
    {
        return $this->hasOne(Trainee::class, 'user_id', 'user_id');
    }
}
