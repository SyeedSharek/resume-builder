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
        Schema::table('job_applications', function (Blueprint $table) {
            $table->string('email')->nullable()->after('last_name');
            $table->string('phone')->nullable()->after('email');
            $table->text('cover_letter')->nullable()->after('phone');
            $table->json('additional_answers')->nullable()->after('cover_letter');
            $table->timestamp('applied_at')->nullable()->after('additional_answers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'phone',
                'cover_letter',
                'additional_answers',
                'applied_at'
            ]);
        });
    }
};