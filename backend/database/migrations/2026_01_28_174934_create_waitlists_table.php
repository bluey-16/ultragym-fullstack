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
        Schema::create('waitlists', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('booking_id', 36)->constrained()->onDelete('cascade');
            $table->string('user_id', 36)->constrained()->onDelete('cascade');
            $table->integer('position');
            $table->string('status'); // waiting, promoted, expired, cancelled
            $table->timestamps();

            $table->unique(['booking_id', 'user_id']);
            $table->unique(['booking_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};
