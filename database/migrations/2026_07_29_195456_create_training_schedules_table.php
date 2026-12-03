<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create-or-alter so this stays idempotent if the table already exists.
        if (!Schema::hasTable('training_schedules')) {
            Schema::create('training_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('trainee_id')->constrained()->cascadeOnDelete();
                $table->foreignId('department_id')->constrained()->cascadeOnDelete();
                $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->text('objectives')->nullable();
                $table->string('status')->default('Active');
                $table->timestamps();
            });
        } else {
            Schema::table('training_schedules', function (Blueprint $table) {
                if (!Schema::hasColumn('training_schedules', 'trainee_id')) {
                    $table->foreignId('trainee_id')->constrained()->cascadeOnDelete();
                }
                if (!Schema::hasColumn('training_schedules', 'department_id')) {
                    $table->foreignId('department_id')->constrained()->cascadeOnDelete();
                }
                if (!Schema::hasColumn('training_schedules', 'mentor_id')) {
                    $table->foreignId('mentor_id')->constrained('users')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('training_schedules', 'start_date')) {
                    $table->date('start_date');
                }
                if (!Schema::hasColumn('training_schedules', 'end_date')) {
                    $table->date('end_date');
                }
                if (!Schema::hasColumn('training_schedules', 'objectives')) {
                    $table->text('objectives')->nullable();
                }
                if (!Schema::hasColumn('training_schedules', 'status')) {
                    $table->string('status')->default('Active');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
    }
};