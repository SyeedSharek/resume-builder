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
     Schema::create('social_accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    
    // Social provider information
    $table->string('provider'); // e.g., 'google', 'facebook', 'linkedin', 'github'
    $table->string('provider_id'); // Unique identifier from the provider
    $table->string('provider_token')->nullable(); // Access token
    $table->string('refresh_token')->nullable(); // Refresh token
    $table->timestamp('token_expires_at')->nullable(); // Token expiration
    
    // Profile information from the provider
    $table->string('name')->nullable();
    $table->string('email')->nullable();
    $table->string('avatar')->nullable()->default('assets/images/avatar/default-avatar.webp');
    $table->json('profile_data')->nullable(); // Full profile data from provider
    
    // Account status
    $table->enum('status', ['connected', 'disconnected', 'error'])->default('connected');
    $table->timestamp('last_used_at')->nullable();
    $table->integer('login_count')->default(0);
    
    // Additional metadata
    $table->json('scopes')->nullable(); // Requested permissions/scopes
    $table->string('nickname')->nullable();
    $table->string('locale')->nullable();
    $table->string('timezone')->nullable();
    
    $table->timestamps();
    $table->softDeletes();

    // Indexes
    $table->index('user_id');
    $table->index('provider');
    $table->index('provider_id');
    $table->index('email');
    $table->index('status');
    $table->unique(['user_id', 'provider']);
    $table->unique(['provider', 'provider_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
