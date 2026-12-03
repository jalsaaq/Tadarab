<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Authenticated account. Panel access is gated by Spatie role and approval_status.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string $approval_status
 * @property int|null $department_id
 */
class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'approval_status',
        'department_id',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function trainee()
    {
        return $this->hasOne(Trainee::class);
    }

    public function dailyLogs()
    {
        return $this->hasMany(DailyLog::class);
    }

    /** Evaluations where this user is the trainee under review. */
    public function finalEvaluationsAsTrainee()
    {
        return $this->hasMany(FinalEvaluation::class, 'trainee_id');
    }

    /** Evaluations this user submitted as a Supervisor. */
    public function finalEvaluationsAsSupervisor()
    {
        return $this->hasMany(FinalEvaluation::class, 'supervisor_id');
    }

    /** Home unit for staff scoping (Department Manager / Unit Head / Supervisor / Mentor). */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Restricts Filament panel access by role. Unapproved accounts are denied every panel.
     *
     * - admin: Super Admin, System Administrator
     * - staff: Department Manager, Unit Head, Supervisor, Mentor
     * - trainee: Trainee
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->approval_status !== 'Approved') {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->hasRole(['Super Admin', 'System Administrator']),
            'staff' => $this->hasRole(['Department Manager', 'Unit Head', 'Supervisor', 'Mentor']),
            'trainee' => $this->hasRole('Trainee'),
            default => false,
        };
    }
}
