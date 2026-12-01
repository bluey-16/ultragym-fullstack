<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trainer_profiles', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('user_id', 36)->unique()->constrained()->onDelete('cascade');
            $table->json('specialties')->nullable();
            $table->json('certifications')->nullable();
            $table->text('bio')->nullable();
            $table->json('available_hours')->nullable();
            $table->timestamps();
        });

        Schema::create('trainer_assignments', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('trainer_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('member_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('type'); // primary, secondary, on_floor
            $table->string('status'); // active, paused, ended
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainer_assignments');
        Schema::dropIfExists('trainer_profiles');
    }
};
