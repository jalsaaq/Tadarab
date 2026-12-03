<?php

namespace App\Filament\Staff\Resources\Users;

use App\Filament\Staff\Resources\Users\Pages\CreateUser;
use App\Filament\Staff\Resources\Users\Pages\EditUser;
use App\Filament\Staff\Resources\Users\Pages\ListUsers;
use App\Filament\Staff\Resources\Users\Schemas\UserForm;
use App\Filament\Staff\Resources\Users\Tables\UserTable;
use App\Models\Department;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Staff-panel users: Trainees (scoped) and Mentors (directory). Role assignment stays on Admin.
 */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return __('Users');
    }

    public static function getModelLabel(): string
    {
        return __('User');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Users');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->role(['Trainee', 'Mentor']);
        $user = auth()->user();

        if ($user?->hasRole('Department Manager')) {
            $departmentIds = Department::rootAndDescendantIds();

            return $departmentIds !== []
                ? $query->where(fn (Builder $q) => $q->role('Mentor')->whereIn('department_id', $departmentIds)
                    ->orWhere(fn (Builder $q2) => $q2->role('Trainee')
                        ->whereHas('trainee', fn (Builder $t) => $t->whereIn('department_id', $departmentIds))))
                : $query->whereRaw('1 = 0');
        }

        if ($user?->hasRole('Unit Head')) {
            $departmentId = $user->department_id;

            return $departmentId
                ? $query->where(fn (Builder $q) => $q->role('Mentor')->where('department_id', $departmentId)
                    ->orWhere(fn (Builder $q2) => $q2->role('Trainee')
                        ->whereHas('trainee', fn (Builder $t) => $t->where('department_id', $departmentId))))
                : $query->whereRaw('1 = 0');
        }

        if ($user?->hasRole('Supervisor')) {
            return $query->where(fn (Builder $q) => $q->role('Mentor')
                ->orWhere(fn (Builder $q2) => $q2->role('Trainee')
                    ->whereHas('trainee', fn (Builder $t) => $t->where('supervisor_id', $user->id))));
        }

        if ($user?->hasRole('Mentor')) {
            return $query->where(fn (Builder $q) => $q->role('Mentor')
                ->orWhere(fn (Builder $q2) => $q2->role('Trainee')
                    ->whereHas('trainee', fn (Builder $t) => $t->where('mentor_id', $user->id))));
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('Department Manager') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return (auth()->user()?->hasRole('Department Manager') ?? false)
            && $record->hasRole('Trainee');
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
