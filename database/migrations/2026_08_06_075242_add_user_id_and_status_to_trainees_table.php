<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            if (!Schema::hasColumn('trainees', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            
            if (!Schema::hasColumn('trainees', 'status')) {
                $table->string('status')->default('Pending')->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            if (Schema::hasColumn('trainees', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('trainees', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};