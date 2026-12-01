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
        Schema::create('booking_participants', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('booking_id', 36)->constrained()->onDelete('cascade');
            $table->string('user_id', 36)->constrained()->onDelete('cascade');
            $table->string('status'); // confirmed, waitlisted, cancelled
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();

            $table->unique(['booking_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_participants');
    }
};
