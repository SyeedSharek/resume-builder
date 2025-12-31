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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2)->default(0);
            $table->integer('duration_days')->default(30);
            $table->boolean('is_free')->default(false);
            $table->boolean('is_popular')->default(false);
            
            // Resume limits
            $table->integer('max_resumes')->default(-1); // -1 = unlimited
            $table->boolean('ai_resume_builder')->default(false);
            $table->integer('max_premium_templates')->default(0);
            
            // Job limits
            $table->integer('max_job_applications')->default(-1);
            $table->boolean('premium_job_access')->default(false);
            
            // Course limits
            $table->integer('max_course_enrollments')->default(-1);
            $table->boolean('premium_course_access')->default(false);
            $table->integer('free_premium_courses')->default(0);
            
            // Enterprise features
            $table->boolean('profile_advertising')->default(false);
            $table->boolean('priority_support')->default(false);
            
            $table->json('features')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};