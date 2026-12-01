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
        Schema::create('resources', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('branch_id', 36)->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type'); // room, equipment, staff_trainer, staff_therapist
            $table->string('staff_user_id', 36)->nullable()->constrained('users')->onDelete('cascade'); // if type is staff
            $table->integer('capacity')->default(1);
            $table->string('status')->default('available'); // available, out_of_service, maintenance
            $table->json('metadata')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
