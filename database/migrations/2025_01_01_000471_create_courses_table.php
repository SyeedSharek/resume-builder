<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('course_category_id')
                ->constrained('course_categories')
                ->cascadeOnDelete();

            $table->foreignId('instructor_id') // link to users table
                ->constrained('users')
                ->cascadeOnDelete();

            // Course Info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description');              // detailed course content
            $table->string('thumbnail')->nullable();      // cover image
            $table->string('level')->default('Beginner'); // Beginner, Intermediate, Advanced
            $table->integer('duration')->nullable();      // in minutes


            $table->decimal('price', 10, 2)->default(0); // 0 = Free
            $table->decimal('discount_price', 10, 2)->nullable();

            // Metadata
            $table->boolean('is_published')->default(false)->index();
            $table->integer('views')->default(0);
            $table->integer('enrollments')->default(0);
            $table->decimal('rating', 3, 1)->default(0.0); // avg rating (0.0 - 5.0)

            $table->boolean('is_premium')->default(false);
            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
