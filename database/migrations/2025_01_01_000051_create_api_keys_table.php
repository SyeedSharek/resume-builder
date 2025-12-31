<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider'); // openai, google, anthropic, stripe, etc
            $table->string('service_type')->default('ai'); // ai, payment, storage, communication
            $table->text('api_key');
            $table->text('secret_key')->nullable();
            $table->json('config')->nullable(); // additional settings
            $table->boolean('is_active')->default(true);
            $table->integer('rate_limit')->nullable();
            $table->string('region')->nullable();
            $table->boolean('is_fallback')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_keys');
    }
};