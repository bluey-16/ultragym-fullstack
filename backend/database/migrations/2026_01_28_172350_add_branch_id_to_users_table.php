<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignUuid('last_active_branch_id')->nullable()->constrained('branches')->onDelete('set null');
            $table->boolean('is_super_admin')->default(false);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['last_active_branch_id']);
            $table->dropColumn(['last_active_branch_id', 'is_super_admin', 'deleted_at']);
        });
    }
};
