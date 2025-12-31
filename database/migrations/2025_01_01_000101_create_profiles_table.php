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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->unique();

            // Personal Information
            $table->string('title')->nullable()->comment('Professional title/headline');
            $table->text('summary')->nullable()->comment('Professional summary/bio');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other', 'prefer_not_to_say'])->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('cover_photo')->nullable();

            // Contact Information
            $table->string('phone')->nullable();
            $table->string('alternate_phone')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();
            $table->decimal('latitude', 10, 7)->nullable()->comment('Latitude');
            $table->decimal('longitude', 10, 7)->nullable()->comment('Longitude');
            $table->string('timezone')->default('UTC');

            // Professional Information
            $table->decimal('current_salary', 12, 2)->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();
            $table->string('salary_currency', 3)->default('USD');
            $table->enum('salary_type', ['hourly', 'daily', 'weekly', 'monthly', 'yearly'])->default('yearly');
            $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'freelance', 'internship'])->nullable();
            $table->string('current_job_title')->nullable();
            $table->string('current_company')->nullable();
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'executive'])->nullable();
            $table->integer('total_experience_years')->default(0);
            $table->integer('total_experience_months')->default(0);

            // Social Profiles
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('website_url')->nullable();
            $table->json('other_social_links')->nullable();

            // Preferences
            $table->json('job_preferences')->nullable()->comment('Preferred job types, locations, etc.');
            $table->json('notification_preferences')->nullable();
            $table->json('privacy_settings')->nullable();

            // Verification
            $table->enum('profile_completion', ['basic', 'intermediate', 'advanced', 'complete'])->default('basic');
            $table->integer('completion_percentage')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();

            // Status
            $table->enum('visibility', ['public', 'private', 'connections_only'])->default('public');
            $table->boolean('is_searchable')->default(true);
            $table->boolean('available_for_work')->default(true);
            $table->boolean('open_to_relocation')->default(false);
            $table->boolean('open_to_remote')->default(false);

            // Statistics
            $table->integer('profile_views')->default(0);
            $table->integer('resume_views')->default(0);
            $table->integer('connection_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('user_id');
            $table->index('city');
            $table->index('country');
            $table->index('experience_level');
            $table->index('employment_type');
            $table->index('is_searchable');
            $table->index('available_for_work');
            $table->index('visibility');
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
