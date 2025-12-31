<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $orders = Order::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }

        $invoiceData = [
            [
                'user_id' => $users->random()->id,
                'order_id' => $orders->isNotEmpty() ? $orders->random()->id : null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 299.99,
                'tax_amount' => 29.99,
                'total_amount' => 329.98,
                'status' => 'paid',
                'due_date' => now()->addDays(30),
                'paid_at' => now()->subDays(5),
                'notes' => 'Premium subscription service - Annual plan',
            ],
            [
                'user_id' => $users->random()->id,
                'order_id' => $orders->isNotEmpty() ? $orders->random()->id : null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 149.50,
                'tax_amount' => 14.95,
                'total_amount' => 164.45,
                'status' => 'pending',
                'due_date' => now()->addDays(15),
                'paid_at' => null,
                'notes' => 'Course enrollment fee - Advanced Laravel Development',
            ],
            [
                'user_id' => $users->random()->id,
                'order_id' => null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 89.99,
                'tax_amount' => 8.99,
                'total_amount' => 98.98,
                'status' => 'overdue',
                'due_date' => now()->subDays(10),
                'paid_at' => null,
                'notes' => 'Monthly subscription - Job posting credits',
            ],
            [
                'user_id' => $users->random()->id,
                'order_id' => $orders->isNotEmpty() ? $orders->random()->id : null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 199.00,
                'tax_amount' => 19.90,
                'total_amount' => 218.90,
                'status' => 'paid',
                'due_date' => now()->addDays(30),
                'paid_at' => now()->subDays(2),
                'notes' => 'Professional CV review and optimization service',
            ],
            [
                'user_id' => $users->random()->id,
                'order_id' => null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 49.99,
                'tax_amount' => 4.99,
                'total_amount' => 54.98,
                'status' => 'cancelled',
                'due_date' => now()->addDays(30),
                'paid_at' => null,
                'notes' => 'Basic plan subscription - Cancelled by customer request',
            ],
            [
                'user_id' => $users->random()->id,
                'order_id' => $orders->isNotEmpty() ? $orders->random()->id : null,
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'amount' => 399.99,
                'tax_amount' => 40.00,
                'total_amount' => 439.99,
                'status' => 'pending',
                'due_date' => now()->addDays(45),
                'paid_at' => null,
                'notes' => 'Enterprise package - Multiple job postings and premium features',
            ],
        ];

        foreach ($invoiceData as $data) {
            Invoice::create($data);
        }

        $this->command->info('Invoice seeder completed successfully!');
    }
}