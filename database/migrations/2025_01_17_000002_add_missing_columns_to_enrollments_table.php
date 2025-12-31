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
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'enrolled_at')) {
                $table->timestamp('enrolled_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('enrollments', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('enrolled_at');
            }
            
            // Change progress_percentage to decimal
            $table->decimal('progress_percentage', 5, 2)->default(0)->change();
        });
        
        // Handle status column separately with raw SQL
        DB::statement("ALTER TABLE enrollments MODIFY COLUMN status ENUM('pending', 'active', 'completed', 'cancelled', 'approved', 'rejected') DEFAULT 'pending'");
        
        // Update existing data
        DB::table('enrollments')
            ->where('status', 'approved')
            ->update(['status' => 'active']);
            
        DB::table('enrollments')
            ->where('status', 'rejected')
            ->update(['status' => 'cancelled']);
            
        // Remove old enum values
        DB::statement("ALTER TABLE enrollments MODIFY COLUMN status ENUM('pending', 'active', 'completed', 'cancelled') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn(['enrolled_at', 'completed_at']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->change();
            $table->integer('progress_percentage')->default(0)->change();
        });
    }
};