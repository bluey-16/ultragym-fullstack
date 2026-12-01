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
        Schema::create('entitlement_resets', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('membership_id', 36)->constrained()->onDelete('cascade');
            $table->timestamp('last_reset_at');
            $table->timestamp('next_reset_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entitlement_resets');
    }
};
