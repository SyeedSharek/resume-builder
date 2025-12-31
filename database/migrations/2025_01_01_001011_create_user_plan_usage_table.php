<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_plan_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Remove foreign key constraint since user_subscriptions structure is different

            // Usage counters
            $table->integer('resumes_created')->default(0);
            $table->integer('ai_resumes_used')->default(0);
            $table->integer('premium_templates_used')->default(0);
            $table->integer('job_applications_made')->default(0);
            $table->integer('premium_job_applications')->default(0);
            $table->integer('course_enrollments')->default(0);
            $table->integer('premium_course_enrollments')->default(0);

            // Reset tracking
            $table->date('last_reset_date')->default(now());
            $table->timestamps();

            $table->unique(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_plan_usage');
    }
};
