<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('nutrition_plans', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('member_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('trainer_id', 36)->constrained('users')->onDelete('cascade');
            $table->json('content'); // Calories, macros, meal guidance
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('body_measurements', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('member_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('recorded_by_id', 36)->constrained('users')->onDelete('cascade');
            $table->string('type'); // weight, body_fat_pct, etc.
            $table->decimal('value', 8, 2);
            $table->string('unit');
            $table->timestamp('recorded_at');
            $table->timestamps();
            $table->softDeletes(); // Immutable history via soft deletes for corrections
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('body_measurements');
        Schema::dropIfExists('nutrition_plans');
    }
};
