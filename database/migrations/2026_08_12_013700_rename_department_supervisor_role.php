<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rename "Department Supervisor" back to "Supervisor" in place so existing
     * model_has_roles assignments stay attached. "Unit Head" is a separate role.
     */
    public function up(): void
    {
        DB::table('roles')
            ->where('name', 'Department Supervisor')
            ->update(['name' => 'Supervisor']);
    }

    public function down(): void
    {
        DB::table('roles')
            ->where('name', 'Supervisor')
            ->update(['name' => 'Department Supervisor']);
    }
};
