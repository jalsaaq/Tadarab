<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            $table->string('division')->nullable();
            $table->string('placement_letter')->nullable(); 
            $table->string('acceptance_letter')->nullable(); 
            $table->string('starting_form')->nullable(); 
            $table->string('training_plan')->nullable(); 
        });
    }

    public function down(): void
    {
        Schema::table('trainees', function (Blueprint $table) {
            $table->dropColumn([
                'division', 
                'placement_letter', 
                'acceptance_letter', 
                'starting_form', 
                'training_plan'
            ]);
        });
    }
};