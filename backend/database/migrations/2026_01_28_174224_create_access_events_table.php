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
        Schema::create('access_events', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('user_id', 36)->nullable()->constrained()->onDelete('set null');
            $table->string('resource_type'); // turnstile, spa_room, class
            $table->string('resource_id');
            $table->boolean('is_granted');
            $table->string('deny_reason')->nullable();
            $table->json('context')->nullable(); // info about plan, entitlement, etc. at time of access
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_events');
    }
};
