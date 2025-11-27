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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
              $table->foreignid('user_id')->constrained('users')->onDelete('cascade');
              $table->foreignid('workout_id')->constrained('workouts')->onDelete('cascade');
              $table->date('schedule_date');
              $table->time('schedule_time');
              $table->enum('status',['planned','done','skipped'])->default('planned');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
