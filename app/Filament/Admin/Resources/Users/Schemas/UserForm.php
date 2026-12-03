<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Filament\Shared\Schemas\TraineeProfileSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Admin user form: account, roles, approval, and optional trainee profile.
 */
class UserForm
{
    /**
     * @var array<int, string>
     */
    protected const DEPARTMENT_SCOPED_ROLES = [
        'Department Manager',
        'Unit Head',
        'Supervisor',
        'Mentor',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Account'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label(__('Email'))
                            ->email()
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label(__('Phone'))
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('password')
                            ->label(__('Password'))
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255),
                    ])->columns(2),

                Section::make(__('Access & Approval'))
                    ->schema([
                        Select::make('roles')
                            ->label(__('Roles'))
                            ->relationship('roles', 'name')
                            // Spatie stores role names in English; __() localizes the dropdown labels.
                            ->getOptionLabelFromRecordUsing(fn ($record) => __($record->name))
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->live(),
                        Select::make('approval_status')
                            ->label(__('Approval Status'))
                            ->options([
                                'Pending' => __('Pending'),
                                'Approved' => __('Approved'),
                                'Rejected' => __('Rejected'),
                            ])
                            // Admin-created accounts are already vetted; self-reg/SSO still default to Pending.
                            ->default('Approved')
                            ->required(),
                        Select::make('permissions')
                            ->label(__('Direct Permissions (Exceptions)'))
                            ->relationship('permissions', 'name')
                            ->multiple()
                            ->preload()
                            ->columnSpanFull(),

                        Select::make('department_id')
                            ->label(__('Department'))
                            ->relationship('department', 'name')
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get, ?Model $record): bool => static::isDepartmentScopedRoleContext($get, $record))
                            ->required(fn (Get $get, ?Model $record): bool => static::isDepartmentScopedRoleContext($get, $record)),
                    ])->columns(2),

                TraineeProfileSection::make(),
            ]);
    }

    /** True when the form's roles (or the existing user) include a department-scoped staff role. */
    protected static function isDepartmentScopedRoleContext(Get $get, ?Model $record): bool
    {
        if ($record && method_exists($record, 'hasRole') && $record->hasRole(self::DEPARTMENT_SCOPED_ROLES)) {
            return true;
        }

        $selectedRoleIds = $get('roles') ?? [];

        if (empty($selectedRoleIds)) {
            return false;
        }

        $roleIds = Role::whereIn('name', self::DEPARTMENT_SCOPED_ROLES)->pluck('id');

        return $roleIds->intersect($selectedRoleIds)->isNotEmpty();
    }
}
