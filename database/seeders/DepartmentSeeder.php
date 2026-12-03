<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

/**
 * Legacy English department tree. Prefer DepartmentHierarchySeeder; this seeder
 * re-parents leftover departments under "Other" instead of deleting them.
 */
class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Department::firstOrCreate(
            ['name' => 'Information Technology'],
        );

        $children = [
            'Infrastructure',
            'Solutions & Database Management',
            'Technical Support & Maintenance',
        ];

        foreach ($children as $childName) {
            Department::firstOrCreate(
                ['name' => $childName],
                ['parent_id' => $parent->id],
            )->fill(['parent_id' => $parent->id])->save();
        }

        $other = Department::firstOrCreate(
            ['name' => 'Other'],
        );

        $canonicalNames = array_merge(
            ['Information Technology', 'Other'],
            $children,
        );

        // Fold leftover top-level departments under "Other" without changing their IDs.
        Department::whereNotIn('name', $canonicalNames)
            ->whereNull('parent_id')
            ->where('id', '!=', $other->id)
            ->update(['parent_id' => $other->id]);
    }
}
