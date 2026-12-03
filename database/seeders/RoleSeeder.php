<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/**
 * Creates (and, if needed, renames) the Spatie roles used across all panels.
 */
class RoleSeeder extends Seeder
{
    /**
     * Ensure every role used by Filament resources and hasRole() scoping exists.
     */
    public function run(): void
    {
        // Rename in place so existing role assignments stay attached. "Unit Head" is a separate role.
        if (
            Role::where('name', 'Department Supervisor')->exists()
            && ! Role::where('name', 'Supervisor')->exists()
        ) {
            Role::where('name', 'Department Supervisor')->update(['name' => 'Supervisor']);
        }

        $roles = [
            'Super Admin',
            'System Administrator',
            'Department Manager',
            'Unit Head',
            'Supervisor',
            'Mentor',
            'Trainee',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }
    }
}
