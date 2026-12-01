<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('name');
            $table->string('category');
            $table->string('video_url')->nullable();
            $table->string('muscle_group')->nullable();
            $table->timestamps();
        });

        Schema::create('workout_templates', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->nullable()->constrained()->onDelete('cascade');
            $table->string('trainer_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->json('structure'); // { "exercises": [...] }
            $table->timestamps();
        });

        Schema::create('workout_programs', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('member_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('trainer_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status'); // active, completed, archived
            $table->timestamps();
        });

        Schema::create('workout_logs', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('program_id', 36)->nullable()->constrained('workout_programs')->onDelete('set null');
            $table->string('member_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('exercise_id', 36)->constrained('exercises')->onDelete('cascade');
            $table->integer('set_number');
            $table->decimal('weight_kg', 8, 2)->nullable();
            $table->integer('reps')->nullable();
            $table->integer('rpe')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('completed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_logs');
        Schema::dropIfExists('workout_programs');
        Schema::dropIfExists('workout_templates');
        Schema::dropIfExists('exercises');
    }
};
