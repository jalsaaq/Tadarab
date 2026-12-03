<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent if this column was already added on a previous run.
        if (!Schema::hasColumn('daily_logs', 'department_id')) {
            Schema::table('daily_logs', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            });
        }

        $logs = DB::table('daily_logs')->get();
        
        foreach ($logs as $log) {
            $oldColumnName = $log->department_name; 

            if (!$oldColumnName) continue;

            $dept = DB::table('departments')->where('name', $oldColumnName)->first();

            // Known legacy label mapped to the current canonical department name.
            if (!$dept && $oldColumnName === 'IT - Infrastructure & Networks') {
                $dept = DB::table('departments')->where('name', 'Infrastructure & Cloud Computing')->first();
            }

            if ($dept) {
                DB::table('daily_logs')->where('id', $log->id)->update(['department_id' => $dept->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('daily_logs', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};