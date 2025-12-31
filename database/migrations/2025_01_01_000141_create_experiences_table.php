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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->comment('Links to the user who owns this experience record');
            $table->unsignedBigInteger('resume_id')->nullable()->index()->comment('Links to the resume this experience belongs to');
            $table->string('job_title')->comment('Job title or position held');
            $table->string('company_name')->comment('Name of the company or organization');
            $table->string('location')->nullable()->comment('Location of the job');
            $table->date('start_date')->comment('Start date of the job');
            $table->date('end_date')->nullable()->comment('End date of the job or null if ongoing');
            $table->boolean('is_current')->default(false)->comment('Indicates if the job is currently held');
            $table->text('description')->nullable()->comment('Details about responsibilities and achievements');
            $table->string('employment_type')->nullable()->comment('e.g., Full-time, Part-time, Contract');
            $table->integer('order')->default(100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
