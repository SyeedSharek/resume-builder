<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourseCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('name')->index(); // searchable
            $table->string('slug')->unique(); // SEO-friendly URL

            // Hierarchy (if you want parent-child categories)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('course_categories')
                ->cascadeOnDelete();

            // Optional: meta info for SEO and filtering
            $table->string('icon')->nullable(); // category icon (Bootstrap icon, FontAwesome, etc.)
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes(); // keep history safe
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_categories');
    }
}
