<?php

namespace App\Filament\Shared\Schemas;

use App\Models\User;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

/**
 * Shared role/approval tabs for the Admin and Staff UserResource list pages.
 * Role tabs exclude Pending users so they do not also appear on the Pending tab.
 */
class UserTabs
{
    protected const PENDING_STATUS = 'Pending';

    /**
     * @param  array<int, string>  $keys  Which tabs to include, in order. Valid keys:
     *                                    'admins', 'managers', 'unit-heads', 'supervisors',
     *                                    'trainees', 'mentors', 'pending'.
     * @return array<string, Tab>
     */
    public static function make(array $keys): array
    {
        $all = [
            'admins' => Tab::make(__('System Admins'))
                ->badge(fn (): int => User::role(['Super Admin', 'System Administrator'])
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role(['Super Admin', 'System Administrator'])
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'managers' => Tab::make(__('Managers'))
                ->badge(fn (): int => User::role('Department Manager')
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role('Department Manager')
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'unit-heads' => Tab::make(__('Unit Heads'))
                ->badge(fn (): int => User::role('Unit Head')
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role('Unit Head')
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'supervisors' => Tab::make(__('Supervisors'))
                ->badge(fn (): int => User::role('Supervisor')
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role('Supervisor')
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'trainees' => Tab::make(__('Trainees'))
                ->badge(fn (): int => User::role('Trainee')
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role('Trainee')
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'mentors' => Tab::make(__('Mentors'))
                ->badge(fn (): int => User::role('Mentor')
                    ->where('approval_status', '!=', self::PENDING_STATUS)->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->role('Mentor')
                    ->where('approval_status', '!=', self::PENDING_STATUS)),

            'pending' => Tab::make(__('Pending Approval'))
                ->badge(fn (): int => User::query()->where('approval_status', self::PENDING_STATUS)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('approval_status', self::PENDING_STATUS)),
        ];

        return array_intersect_key($all, array_flip($keys));
    }
}
