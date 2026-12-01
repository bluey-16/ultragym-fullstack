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
        Schema::create('spa_bookings', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('user_id', 36)->nullable()->constrained()->onDelete('set null'); // null for walk-ins
            $table->string('membership_id', 36)->nullable()->constrained()->onDelete('set null');
            $table->string('service_id', 36); // Logic to map to specialized spa services
            $table->timestamp('booked_at');
            $table->integer('duration_minutes');
            $table->string('status'); // pending, confirmed, completed, cancelled, no_show
            $table->boolean('is_member_entitlement')->default(false);
            $table->decimal('price', 10, 2)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spa_bookings');
    }
};
