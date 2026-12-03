<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('training_schedules', 'time')) {
                $table->time('time')->nullable();
            }
            if (!Schema::hasColumn('training_schedules', 'event_type')) {
                $table->string('event_type')->default('Rotation');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_schedules', function (Blueprint $table) {
            //
        });
    }
};
