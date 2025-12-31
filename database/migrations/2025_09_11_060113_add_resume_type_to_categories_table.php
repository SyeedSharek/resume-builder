<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE categories MODIFY COLUMN type ENUM('skill', 'job', 'education', 'certification', 'language', 'award', 'project', 'interest', 'reference', 'volunteer', 'resume', 'other') DEFAULT 'skill'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE categories MODIFY COLUMN type ENUM('skill', 'job', 'education', 'certification', 'language', 'award', 'project', 'interest', 'reference', 'volunteer', 'other') DEFAULT 'skill'");
    }
};
