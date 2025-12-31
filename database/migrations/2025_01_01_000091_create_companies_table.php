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
      Schema::create('companies', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->string('website')->nullable();
    $table->text('description')->nullable();
    $table->string('logo')->nullable();
    $table->string('cover_image')->nullable();
    $table->string('industry')->nullable();
    $table->integer('company_size')->nullable()->comment('Number of employees');
    $table->enum('company_size_range', ['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'])->nullable();
    $table->year('founded_year')->nullable();
    $table->string('address')->nullable();
    $table->string('city')->nullable();
    $table->string('state')->nullable();
    $table->string('country')->nullable();
    $table->string('postal_code')->nullable();
    $table->decimal('latitude', 10, 7)->nullable()->comment('Latitude');
    $table->decimal('longitude', 10, 7)->nullable()->comment('Longitude');
    $table->string('timezone')->default('UTC');
    $table->json('social_links')->nullable();
    $table->json('tags')->nullable();
    $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
    $table->timestamp('verified_at')->nullable();
    $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
    $table->decimal('rating', 3, 2)->default(0);
    $table->integer('review_count')->default(0);
    $table->integer('job_count')->default(0);
    $table->integer('view_count')->default(0);
    $table->boolean('is_featured')->default(false);
    $table->timestamp('featured_until')->nullable();
    $table->string('tax_id')->nullable();
    $table->string('registration_number')->nullable();
    $table->timestamps();
    $table->softDeletes();

    // Indexes
    $table->index('slug');
    $table->index('industry');
    $table->index('verification_status');
    $table->index('status');
    $table->index('is_featured');
    $table->index('company_size_range');
    $table->index(['country', 'state', 'city']);
    $table->index(['latitude', 'longitude']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
