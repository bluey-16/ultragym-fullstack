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
        Schema::create('memberships', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('user_id', 36)->constrained()->onDelete('cascade');
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('membership_plan_id', 36)->constrained()->onDelete('cascade');
            $table->string('status'); // lead, active, grace, suspended, frozen, expired
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('last_payment_at')->nullable();
            $table->timestamp('next_billing_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
