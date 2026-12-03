<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Final evaluation workflow. Participant FKs point at `users` (same
     * convention as DailyLog) so Supervisors and Managers stay on one table.
     */
    public function up(): void
    {
        Schema::create('final_evaluations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trainee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();

            // Criteria scored 1–4; nullable until the Supervisor submits.
            $table->unsignedTinyInteger('enthusiasm')->nullable();
            $table->unsignedTinyInteger('work_quality')->nullable();
            $table->unsignedTinyInteger('initiative')->nullable();
            $table->unsignedTinyInteger('dependability')->nullable();
            $table->unsignedTinyInteger('learning_ability')->nullable();
            $table->unsignedTinyInteger('judgment')->nullable();
            $table->unsignedTinyInteger('relations')->nullable();
            $table->unsignedTinyInteger('attendance')->nullable();
            $table->unsignedTinyInteger('punctuality')->nullable();

            $table->text('comments')->nullable();

            // draft | pending_manager | approved
            $table->string('status')->default('draft');

            // Recalculated on save. Max is 36 (9 criteria × 4), not 35.
            $table->unsignedTinyInteger('total_score')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('final_evaluations');
    }
};
