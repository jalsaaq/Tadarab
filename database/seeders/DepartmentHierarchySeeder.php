<?php

namespace Database\Seeders;

use App\Models\DailyLog;
use App\Models\Department;
use App\Models\Trainee;
use App\Models\TrainingPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

/**
 * Default IT department hierarchy.
 *
 * Renames legacy English-named departments in place (IDs and FKs stay valid),
 * creates any missing official units, and re-homes stray rows onto "أخرى"
 * (Other) before leftover departments are removed. Staff with no department_id
 * are also defaulted to Other — scoped visibility treats a missing department
 * as "sees nothing".
 */
class DepartmentHierarchySeeder extends Seeder
{
    /**
     * Canonical child unit names, in display order.
     *
     * @var array<int, string>
     */
    protected const CHILDREN = [
        'إدارة الحلول وقواعد البيانات',
        'وحدة الدعم الفني والصيانة',
        'إدارة البنية التحتية والحوسبة السحابية',
        'وحدة الجودة الشاملة التقنية',
    ];

    /**
     * Legacy English names keyed by the Arabic canonical name they map to.
     * Used to rename existing rows in place so foreign keys stay valid.
     *
     * @var array<string, string>
     */
    protected const LEGACY_NAMES = [
        'تقنية المعلومات' => 'Information Technology',
        'إدارة البنية التحتية والحوسبة السحابية' => 'Infrastructure',
        'إدارة الحلول وقواعد البيانات' => 'Solutions & Database Management',
        'وحدة الدعم الفني والصيانة' => 'Technical Support & Maintenance',
        'أخرى' => 'Other',
    ];

    /**
     * Staff roles that require a department_id for scoped visibility.
     *
     * @var array<int, string>
     */
    protected const DEPARTMENT_SCOPED_ROLES = [
        'Department Manager',
        'Unit Head',
        'Supervisor',
        'Mentor',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            Role::firstOrCreate(['name' => 'Unit Head', 'guard_name' => 'web']);

            $root = $this->firstOrRename(Department::ROOT_NAME);
            $root->update(['parent_id' => null]);

            foreach (self::CHILDREN as $childName) {
                $this->firstOrRename($childName)->update(['parent_id' => $root->id]);
            }

            $other = $this->firstOrRename(Department::FALLBACK_NAME);
            $other->update(['parent_id' => null]);

            $canonicalIds = [
                $root->id,
                $other->id,
                ...Department::query()->where('parent_id', $root->id)->pluck('id')->all(),
            ];

            $strayIds = Department::query()->whereNotIn('id', $canonicalIds)->pluck('id');

            foreach ($strayIds as $strayId) {
                $this->reassignDepartmentData((int) $strayId, $other->id);
            }

            Department::query()->whereIn('id', $strayIds)->delete();

            User::query()
                ->whereNull('department_id')
                ->whereHas('roles', fn ($query) => $query->whereIn('name', self::DEPARTMENT_SCOPED_ROLES))
                ->update(['department_id' => $other->id]);
        });
    }

    /**
     * Resolve by canonical name, renaming a legacy row in place if needed so
     * its id (and existing FKs) are preserved.
     */
    protected function firstOrRename(string $canonicalName): Department
    {
        $department = Department::query()->where('name', $canonicalName)->first();

        if ($department) {
            return $department;
        }

        $legacyName = self::LEGACY_NAMES[$canonicalName] ?? null;
        $department = $legacyName ? Department::query()->where('name', $legacyName)->first() : null;

        if ($department) {
            $department->update(['name' => $canonicalName]);

            return $department;
        }

        return Department::create(['name' => $canonicalName]);
    }

    /**
     * Re-home rows off a stray department before deletion so cascadeOnDelete
     * FKs do not silently drop data.
     */
    protected function reassignDepartmentData(int $fromId, int $toId): void
    {
        User::query()->where('department_id', $fromId)->update(['department_id' => $toId]);
        Trainee::query()->where('department_id', $fromId)->update(['department_id' => $toId]);
        DailyLog::query()->where('department_id', $fromId)->update(['department_id' => $toId]);
        TrainingPlan::query()->where('department_id', $fromId)->update(['department_id' => $toId]);
    }
}
