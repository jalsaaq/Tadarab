<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('trainees', 'mentor_id')) {
            Schema::table('trainees', function (Blueprint $table) {
                $table->foreignId('mentor_id')->nullable()->after('supervisor_id')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('trainees', 'mentor_id')) {
            Schema::table('trainees', function (Blueprint $table) {
                $table->dropForeign(['mentor_id']);
                $table->dropColumn('mentor_id');
            });
        }
    }
};
