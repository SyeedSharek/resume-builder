<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->default('text'); // text, image, audio, video
            $table->string('provider')->nullable(); // openai, google, anthropic
            $table->json('settings')->nullable();
            $table->json('role_access')->nullable(); // which roles can access
            $table->boolean('is_active')->default(true);
            $table->integer('request_limit')->nullable();
            $table->decimal('cost_per_request', 8, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_tools');
    }
};