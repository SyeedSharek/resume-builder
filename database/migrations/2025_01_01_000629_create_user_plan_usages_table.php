<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_plan_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_id')->constrained()->onDelete('cascade');
            $table->integer('resumes_used')->default(0);
            $table->integer('ai_resumes_used')->default(0);
            $table->integer('premium_templates_used')->default(0);
            $table->integer('job_applications_used')->default(0);
            $table->integer('premium_jobs_used')->default(0);
            $table->integer('course_enrollments_used')->default(0);
            $table->integer('premium_courses_used')->default(0);
            $table->date('usage_month');
            $table->timestamps();
            
            $table->unique(['user_id', 'usage_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_plan_usages');
    }
};