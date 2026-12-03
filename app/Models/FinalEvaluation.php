<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * End-of-program evaluation. Workflow: draft → pending_manager → approved.
 * trainee_id, supervisor_id, and manager_id all reference users.id.
 *
 * @property int $id
 * @property int $trainee_id
 * @property int $supervisor_id
 * @property int|null $manager_id
 * @property string $status
 * @property int $total_score
 */
class FinalEvaluation extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING_MANAGER = 'pending_manager';

    public const STATUS_APPROVED = 'approved';

    /**
     * Academic criteria, each scored 1 (Poor) to 4 (Excellent).
     *
     * @var array<int, string>
     */
    public const CRITERIA = [
        'enthusiasm',
        'work_quality',
        'initiative',
        'dependability',
        'learning_ability',
        'judgment',
        'relations',
        'attendance',
        'punctuality',
    ];

    /**
     * 9 criteria × 4 points. The original spec said "out of 35", but a 1–4
     * scale on 9 items caps at 36; using 35 would make a perfect score exceed 100%.
     */
    public const MAX_SCORE = 36;

    protected $fillable = [
        'trainee_id',
        'supervisor_id',
        'manager_id',
        'enthusiasm',
        'work_quality',
        'initiative',
        'dependability',
        'learning_ability',
        'judgment',
        'relations',
        'attendance',
        'punctuality',
        'comments',
        'status',
        'total_score',
    ];

    protected function casts(): array
    {
        return [
            'enthusiasm' => 'integer',
            'work_quality' => 'integer',
            'initiative' => 'integer',
            'dependability' => 'integer',
            'learning_ability' => 'integer',
            'judgment' => 'integer',
            'relations' => 'integer',
            'attendance' => 'integer',
            'punctuality' => 'integer',
            'total_score' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (FinalEvaluation $evaluation): void {
            $evaluation->total_score = $evaluation->calculateTotalScore();
        });
    }

    public function trainee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainee_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /** Unset criteria count as 0 so incomplete drafts do not inflate the score. */
    public function calculateTotalScore(): int
    {
        return collect(self::CRITERIA)
            ->sum(fn (string $criterion) => (int) ($this->{$criterion} ?? 0));
    }

    public function getPercentageAttribute(): float
    {
        return round(($this->total_score / self::MAX_SCORE) * 100, 1);
    }

    public function isComplete(): bool
    {
        return collect(self::CRITERIA)->every(fn (string $criterion) => filled($this->{$criterion}));
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }
}
