<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DailyLog;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Spatie permission checks for DailyLog.
 */
class DailyLogPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DailyLog');
    }

    public function view(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('View:DailyLog');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DailyLog');
    }

    public function update(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('Update:DailyLog');
    }

    public function delete(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('Delete:DailyLog');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:DailyLog');
    }

    public function restore(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('Restore:DailyLog');
    }

    public function forceDelete(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('ForceDelete:DailyLog');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DailyLog');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DailyLog');
    }

    public function replicate(AuthUser $authUser, DailyLog $dailyLog): bool
    {
        return $authUser->can('Replicate:DailyLog');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DailyLog');
    }

}