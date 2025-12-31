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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_type_id')->nullable()->constrained()->onDelete('cascade');

            // Basic Info
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->text('requirements')->nullable();
            $table->text('responsibilities')->nullable();

            // Location & Work Type
            $table->string('location');
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->enum('employment_type', ['full-time', 'part-time', 'contract', 'freelance', 'internship'])->default('full-time');
            $table->enum('work_type', ['on-site', 'remote', 'hybrid'])->default('on-site');
            $table->boolean('is_remote')->default(false);

            // Experience & Skills
            $table->enum('experience_level', ['entry', 'junior', 'mid', 'senior', 'lead', 'executive'])->default('entry');
            $table->integer('min_experience_years')->default(0);
            $table->integer('max_experience_years')->nullable();
            $table->json('required_skills')->nullable();
            $table->json('preferred_skills')->nullable();
            $table->json('technologies')->nullable();

            // Compensation
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->string('salary_currency', 3)->default('USD');
            $table->enum('salary_type', ['hourly', 'monthly', 'yearly'])->default('yearly');
            $table->boolean('salary_negotiable')->default(false);
            $table->json('benefits')->nullable();

            // Application Details
            $table->date('deadline')->nullable();
            $table->integer('positions_available')->default(1);
            $table->text('application_instructions')->nullable();
            $table->json('application_questions')->nullable();

            // Status & Visibility
            $table->enum('status', ['draft', 'pending', 'active', 'paused', 'closed', 'filled', 'expired'])->default('draft');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_urgent')->default(false);
            $table->timestamp('featured_until')->nullable();

            // SEO & Marketing
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->json('tags')->nullable();

            // Analytics
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('applications_count')->default(0);
            $table->unsignedInteger('shortlisted_count')->default(0);
            $table->unsignedInteger('hired_count')->default(0);

            // Timestamps
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'published_at']);
            $table->index(['company_id', 'status']);
            $table->index(['job_category_id', 'status']);
            $table->index(['location', 'status']);
            $table->index(['employment_type', 'work_type']);
            $table->index(['salary_min', 'salary_max']);
            $table->index(['is_featured', 'is_urgent']);
            $table->index(['created_at', 'status']);

            $table->boolean('is_premium')->default(false);
            $table->decimal('premium_price', 8, 2)->default(0);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
