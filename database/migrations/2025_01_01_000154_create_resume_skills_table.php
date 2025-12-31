<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resume_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('level', ['beginner', 'intermediate', 'advanced', 'expert'])->default('intermediate');
            $table->enum('category', ['technical', 'soft', 'language', 'tools', 'other'])->default('technical');
            $table->integer('proficiency')->default(50); // 0-100
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['resume_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_skills');
    }
};