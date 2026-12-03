<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'approval_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('approval_status')->default('Pending')->after('password');
            });
        }

        // Grandfather existing accounts as Approved, except trainees whose
        // profile status is already Pending (matches the pre-column gate).
        DB::table('users')
            ->whereNotIn('id', function ($query) {
                $query->select('user_id')
                    ->from('trainees')
                    ->where('status', 'Pending');
            })
            ->update(['approval_status' => 'Approved']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'approval_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('approval_status');
            });
        }
    }
};
