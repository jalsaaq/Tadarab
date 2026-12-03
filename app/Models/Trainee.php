<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Cooperative-training profile linked 1:1 to a User account.
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $department_id
 * @property int|null $supervisor_id
 * @property int|null $mentor_id
 */
class Trainee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status_id',
        'name',
        'university_id',
        'major',
        'email',
        'phone',
        'department_id',
        'status',
        'cv_document',
        'division',
        'placement_letter',
        'acceptance_letter',
        'starting_form',
        'training_plan',
        'supervisor_id',
        'mentor_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dailyLogs()
    {
        return $this->hasMany(DailyLog::class, 'user_id', 'user_id');
    }

    public function trainingPlans()
    {
        return $this->hasMany(TrainingPlan::class, 'trainee_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    /** Rotation assignments with per-department planned hours (`department_trainee` pivot). */
    public function assignedDepartments()
    {
        return $this->belongsToMany(Department::class, 'department_trainee')
                    ->withPivot('planned_hours')
                    ->withTimestamps();
    }
}
