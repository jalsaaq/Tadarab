<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the missing `department_id` FK (the model already assumed it) and
 * backfills from the legacy free-text `department` column. The string column
 * is left in place so existing data is not dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('trainees', 'department_id')) {
            Schema::table('trainees', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->after('department')->constrained('departments')->nullOnDelete();
            });
        }

        if (Schema::hasColumn('trainees', 'department')) {
            DB::statement(
                'UPDATE trainees
                 INNER JOIN departments ON departments.name = trainees.department
                 SET trainees.department_id = departments.id
                 WHERE trainees.department_id IS NULL'
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('trainees', 'department_id')) {
            Schema::table('trainees', function (Blueprint $table) {
                $table->dropForeign(['department_id']);
                $table->dropColumn('department_id');
            });
        }
    }
};
