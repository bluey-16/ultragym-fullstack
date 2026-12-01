<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('locker_assignments', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('locker_id', 36)->constrained()->onDelete('cascade');
            $table->string('user_id', 36)->constrained()->onDelete('cascade');
            $table->timestamp('assigned_at');
            $table->timestamp('released_at')->nullable();
            $table->string('status'); // active, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locker_assignments');
    }
};
