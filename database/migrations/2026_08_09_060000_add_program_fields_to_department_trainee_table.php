<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Program fields on the department_trainee pivot, used by TrainingPlan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('department_trainee', function (Blueprint $table) {
            if (! Schema::hasColumn('department_trainee', 'program_start_date')) {
                $table->date('program_start_date')->nullable()->after('planned_hours');
            }

            if (! Schema::hasColumn('department_trainee', 'program_end_date')) {
                $table->date('program_end_date')->nullable()->after('program_start_date');
            }

            if (! Schema::hasColumn('department_trainee', 'total_required_hours')) {
                $table->integer('total_required_hours')->default(200)->after('program_end_date');
            }

            if (! Schema::hasColumn('department_trainee', 'duration_weeks')) {
                $table->integer('duration_weeks')->default(8)->after('total_required_hours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('department_trainee', function (Blueprint $table) {
            foreach (['program_start_date', 'program_end_date', 'total_required_hours', 'duration_weeks'] as $column) {
                if (Schema::hasColumn('department_trainee', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
