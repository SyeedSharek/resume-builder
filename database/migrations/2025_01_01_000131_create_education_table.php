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
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->comment('Links to the user who owns this education record');
            $table->unsignedBigInteger('resume_id')->nullable()->index()->comment('Links to the resume this education belongs to');
            $table->string('institution_name')->comment('Name of the educational institution');
            $table->string('degree')->comment('Degree earned, e.g., Bachelor of Science');
            $table->string('field_of_study')->nullable()->comment('Major or field of study');
            $table->date('start_date')->comment('Start date of education');
            $table->date('end_date')->nullable()->comment('End date of education or null if ongoing');
            $table->decimal('gpa', 4, 2)->nullable()->comment('Grade Point Average');
            $table->text('description')->nullable()->comment('Additional details about the education');
            $table->boolean('is_current')->default(false)->comment('Indicates if the education is ongoing');
            $table->string('location')->nullable()->comment('Location of the institution');
            $table->integer('order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
