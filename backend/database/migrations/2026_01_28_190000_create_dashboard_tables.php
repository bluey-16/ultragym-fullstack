<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('key')->unique(); // e.g., 'KPI_REVENUE'
            $table->string('name');
            $table->string('component_type'); // 'CHART', 'TABLE', 'STAT'
            $table->json('default_permissions')->nullable(); // roles allowed: ['admin', 'manager']
            $table->timestamps();
        });

        Schema::create('dashboard_configs', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('user_id', 36)->constrained()->onDelete('cascade');
            $table->json('widgets'); // [{ "key": "KPI_REVENUE", "visible": true, "order": 1 }]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_configs');
        Schema::dropIfExists('dashboard_widgets');
    }
};
