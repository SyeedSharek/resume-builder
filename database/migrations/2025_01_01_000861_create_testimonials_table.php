<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('student_name')->nullable();
            $table->string('student_email')->nullable();
            $table->string('student_avatar')->nullable();
            $table->string('student_position')->nullable();
            $table->string('student_company')->nullable();
            $table->text('content')->nullable();
            $table->enum('type', ['saas', 'instructor', 'student', 'course', 'recruiter_vendor', 'organization'])->default('student');
            $table->integer('rating')->default(5);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            // status
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->index(['instructor_id', 'is_approved']);
            $table->index(['course_id', 'is_approved']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};