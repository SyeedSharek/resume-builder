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
        Schema::table('a_i_suggestions', function (Blueprint $table) {
            $table->string('type')->nullable()->after('resume_id');
            $table->longText('content')->nullable()->after('type');
            $table->json('metadata')->nullable()->after('suggestion');
            $table->foreignId('resume_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('a_i_suggestions', function (Blueprint $table) {
            $table->dropColumn(['type', 'content', 'metadata']);
        });
    }
};
