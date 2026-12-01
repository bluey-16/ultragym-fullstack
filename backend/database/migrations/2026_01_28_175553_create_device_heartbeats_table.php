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
        Schema::create('device_heartbeats', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('device_id', 36)->constrained()->onDelete('cascade');
            $table->integer('battery_level')->nullable();
            $table->string('status');
            $table->json('metrics')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_heartbeats');
    }
};
