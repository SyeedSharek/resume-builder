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
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->foreignId('job_application_id')->constrained()->onDelete('cascade');
            
            // Interview details
            $table->dateTime('scheduled_at');
            $table->string('location');
            $table->string('meeting_link')->nullable();
            $table->string('meeting_platform')->nullable();
            
            // Notes and checklist
            $table->text('notes')->nullable();
            $table->json('checklist')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};