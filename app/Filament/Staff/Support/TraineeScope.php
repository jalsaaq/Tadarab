<?php

namespace App\Filament\Staff\Support;

use App\Models\Department;
use App\Models\Trainee;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

/**
 * Staff-panel trainee visibility and the shared "Select Trainee" session filter.
 * Lists stay empty until one visible trainee is chosen; widgets share that selection.
 */
class TraineeScope
{
    protected const SESSION_KEY = 'staff.selected_trainee_id';

    /**
     * Option list keyed by trainee id. Labels use User::name (Trainee::name can be stale).
     *
     * @return array<int, string>
     */
    public static function options(?User $user = null): array
    {
        $user ??= auth()->user();

        if (! $user) {
            return [];
        }

        return static::visibleTrainees($user)
            ->with(['user', 'department'])
            ->get()
            ->sortBy(fn (Trainee $trainee) => $trainee->user?->name ?? $trainee->name)
            ->mapWithKeys(fn (Trainee $trainee) => [
                $trainee->id => $trainee->university_id
                    ? ($trainee->user?->name ?? $trainee->name) . " ({$trainee->university_id})"
                    : ($trainee->user?->name ?? $trainee->name),
            ])
            ->all();
    }

    /**
     * Table header filter; persists the selection for dashboard widgets and the calendar.
     *
     * @param  'trainee_id'|'user_id'  $columnMode  Daily logs join on user_id; plans/schedules use trainee_id.
     */
    public static function selectFilter(string $columnMode = 'trainee_id'): SelectFilter
    {
        return SelectFilter::make('selected_trainee')
            ->label(__('Select Trainee'))
            ->options(fn (): array => static::options())
            ->searchable()
            ->default(fn (): ?int => static::selectedTraineeId(auth()->user()))
            ->placeholder(__('Please select a Trainee.'))
            ->query(function (Builder $query, array $data) use ($columnMode): Builder {
                $hasValueKey = array_key_exists('value', $data);
                $id = filled($data['value'] ?? null) ? (int) $data['value'] : null;

                // Do not touch session during pre-hydration (value key absent). Clear is an explicit null.
                if ($id) {
                    static::setSelectedTraineeId($id);
                } elseif ($hasValueKey) {
                    static::setSelectedTraineeId(null);
                }

                $effectiveId = $id ?? ($hasValueKey ? null : static::selectedTraineeId(auth()->user()));

                if (! $effectiveId) {
                    return $query->whereRaw('1 = 0');
                }

                if ($columnMode === 'user_id') {
                    $userId = Trainee::query()->whereKey($effectiveId)->value('user_id');

                    return $userId
                        ? $query->where('user_id', $userId)
                        : $query->whereRaw('1 = 0');
                }

                return $query->where('trainee_id', $effectiveId);
            });
    }

    /** Header-action variant for non-table pages (calendar). */
    public static function selectTraineeAction(): Action
    {
        return Action::make('selectTrainee')
            ->label(__('Select Trainee'))
            ->icon('heroicon-o-user-circle')
            ->color('primary')
            ->modalHeading(__('Select Trainee'))
            ->modalSubmitActionLabel(__('Apply'))
            ->fillForm(fn (): array => [
                'trainee_id' => static::selectedTraineeId(auth()->user()),
            ])
            ->form([
                Select::make('trainee_id')
                    ->label(__('Select Trainee'))
                    ->options(fn (): array => static::options())
                    ->searchable()
                    ->placeholder(__('Please select a Trainee.')),
            ])
            ->action(function (array $data, Component $livewire): void {
                $id = filled($data['trainee_id'] ?? null) ? (int) $data['trainee_id'] : null;
                static::setSelectedTraineeId($id);

                $livewire->redirect(request()->fullUrl(), navigate: false);
            });
    }

    /**
     * Trainees this staff member may see. Highest privilege wins: Manager scope
     * takes precedence over Unit Head / Supervisor / Mentor when roles overlap.
     */
    public static function visibleTrainees(User $user): Builder
    {
        $query = Trainee::query();

        // Manager: entire IT hierarchy, not only the user's own department_id.
        if ($user->hasRole('Department Manager')) {
            $departmentIds = Department::rootAndDescendantIds();

            return $departmentIds !== []
                ? $query->whereIn('department_id', $departmentIds)
                : $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('Unit Head')) {
            return $user->department_id
                ? $query->where('department_id', $user->department_id)
                : $query->whereRaw('1 = 0');
        }

        if ($user->hasRole('Supervisor')) {
            return $query->where('supervisor_id', $user->id);
        }

        if ($user->hasRole('Mentor')) {
            return $query->where('mentor_id', $user->id);
        }

        return $query->whereRaw('1 = 0');
    }

    /** Selected trainee id, or null if unset / no longer in this user's scope. */
    public static function selectedTraineeId(User $user): ?int
    {
        $id = session(self::SESSION_KEY);

        if (blank($id)) {
            return null;
        }

        return static::visibleTrainees($user)->whereKey($id)->exists()
            ? (int) $id
            : null;
    }

    public static function selectedTrainee(User $user): ?Trainee
    {
        $id = static::selectedTraineeId($user);

        return $id ? Trainee::find($id) : null;
    }

    public static function setSelectedTraineeId(?int $id): void
    {
        if ($id) {
            session([self::SESSION_KEY => $id]);
        } else {
            session()->forget(self::SESSION_KEY);
        }
    }
}
