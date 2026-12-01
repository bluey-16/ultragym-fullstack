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
        Schema::create('plan_entitlements', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('membership_plan_id', 36)->constrained()->onDelete('cascade');
            $table->string('service_type'); // gym, spa_sauna, spa_massage, etc.
            $table->integer('limit')->nullable(); // null for unlimited
            $table->string('reset_period')->nullable(); // daily, weekly, monthly, total
            $table->integer('guest_pass_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_entitlements');
    }
};
