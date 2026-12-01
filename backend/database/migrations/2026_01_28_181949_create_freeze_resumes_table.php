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
        Schema::create('freeze_resumes', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('membership_id', 36)->constrained()->onDelete('cascade');
            $table->string('action'); // freeze, resume
            $table->timestamp('triggered_at');
            $table->string('status'); // pending, completed, failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freeze_resumes');
    }
};
