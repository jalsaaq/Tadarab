<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('daily_logs', 'status')) {
                $table->string('status')->default('pending')->after('duration_hours');
            }
        });
    }

    public function down(): void
    {
        Schema::table('daily_logs', function (Blueprint $table) {
            if (Schema::hasColumn('daily_logs', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
