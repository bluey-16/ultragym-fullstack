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
        Schema::create('spa_services', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // massage, sauna, facial, etc.
            $table->integer('duration_minutes');
            $table->decimal('member_price', 10, 2)->nullable();
            $table->decimal('non_member_price', 10, 2)->nullable();
            $table->decimal('guest_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('required_resource_types')->nullable(); // room, bed, therapist
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spa_services');
    }
};
