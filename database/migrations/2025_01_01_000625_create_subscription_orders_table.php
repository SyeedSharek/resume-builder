<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only create if orders table doesn't have the required columns
        if (!Schema::hasColumn('orders', 'plan_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('plan_id')->nullable()->constrained()->onDelete('cascade');
                $table->decimal('tax_amount', 10, 2)->default(0);
                $table->enum('payment_method', ['cod', 'bkash', 'nagad', 'sslcommerz', 'stripe', 'payoneer', 'paypal'])->nullable();
                $table->json('billing_address')->nullable();
                $table->json('payment_details')->nullable();
                $table->timestamp('paid_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'plan_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['plan_id']);
                $table->dropColumn(['plan_id', 'tax_amount', 'payment_method', 'billing_address', 'payment_details', 'paid_at']);
            });
        }
    }
};