<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Organizational unit. Parent/child via `parent_id`; the IT root plus its children
 * form a Department Manager's visibility scope.
 *
 * @property int $id
 * @property string $name
 * @property int|null $parent_id
 */
class Department extends Model
{
    use HasFactory;

    /** Official IT root department name. */
    public const ROOT_NAME = 'تقنية المعلومات';

    /** Catch-all unit used when re-homing orphaned records instead of deleting them. */
    public const FALLBACK_NAME = 'أخرى';

    protected $fillable = [
        'name',
        'planned_hours',
        'parent_id',
    ];

    public function dailyLogs()
    {
        return $this->hasMany(DailyLog::class, 'department_id');
    }

    /**
     * Trainees whose home `department_id` is this unit.
     * Distinct from assignedTrainees(), which uses the department_trainee pivot.
     */
    public function homeTrainees()
    {
        return $this->hasMany(Trainee::class, 'department_id');
    }

    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public static function root(): ?self
    {
        return static::query()->where('name', self::ROOT_NAME)->first();
    }

    public static function fallback(): ?self
    {
        return static::query()->where('name', self::FALLBACK_NAME)->first();
    }

    /**
     * IDs of the IT root plus every direct child unit (Department Manager scope).
     *
     * @return array<int, int>
     */
    public static function rootAndDescendantIds(): array
    {
        $root = static::root();

        if (! $root) {
            return [];
        }

        return [
            $root->id,
            ...static::query()->where('parent_id', $root->id)->pluck('id')->all(),
        ];
    }

    /** Legacy hasManyThrough via training_schedules; retained for existing callers. */
    public function trainees()
    {
        return $this->hasManyThrough(
            Trainee::class,          
            TrainingSchedule::class, 
            'department_id',         
            'id',                    
            'id',                    
            'trainee_id'             
        );
    }

    /** Rotation assignments with per-trainee planned hours (`department_trainee` pivot). */
    public function assignedTrainees()
    {
        return $this->belongsToMany(Trainee::class, 'department_trainee')
                    ->withPivot('planned_hours')
                    ->withTimestamps();
    }
}
