<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_quotas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Nullable role_id so quotas can be scoped to a specific role (e.g., customer, instructor)
            $table->unsignedBigInteger('role_id')->nullable();
            $table->string('quota_type')->default('request'); // request, token, storage, time
            $table->integer('limit_value')->default(0);
            $table->string('period')->default('monthly'); // daily, weekly, monthly, yearly
            $table->boolean('is_active')->default(true);
            $table->decimal('overage_cost', 8, 4)->default(0);
            $table->boolean('allow_overage')->default(false);
            $table->timestamps();

            // Add foreign key to roles (roles migration runs earlier)
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_quotas');
    }
};