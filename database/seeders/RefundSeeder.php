<?php

namespace Database\Seeders;

use App\Models\Refund;
use App\Models\User;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class RefundSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $invoices = Invoice::all();
        
        if ($users->isEmpty() || $invoices->isEmpty()) {
            $this->command->info('No users or invoices found. Please run UserSeeder and InvoiceSeeder first.');
            return;
        }

        $refundData = [
            [
                'user_id' => $users->random()->id,
                'invoice_id' => $invoices->random()->id,
                'amount' => 99.99,
                'reason' => 'Customer requested refund due to service not meeting expectations',
                'status' => 'pending',
                'notes' => 'Customer contacted support via email on ' . now()->subDays(2)->format('Y-m-d'),
            ],
            [
                'user_id' => $users->random()->id,
                'invoice_id' => $invoices->random()->id,
                'amount' => 149.50,
                'reason' => 'Duplicate payment made by customer',
                'status' => 'approved',
                'notes' => 'Verified duplicate transaction in payment gateway',
            ],
            [
                'user_id' => $users->random()->id,
                'invoice_id' => $invoices->random()->id,
                'amount' => 29.99,
                'reason' => 'Course content was not as described',
                'status' => 'rejected',
                'notes' => 'Customer completed 80% of course content before requesting refund',
            ],
            [
                'user_id' => $users->random()->id,
                'invoice_id' => $invoices->random()->id,
                'amount' => 199.00,
                'reason' => 'Technical issues prevented access to premium features',
                'status' => 'approved',
                'notes' => 'Confirmed technical issue on our end, full refund approved',
            ],
            [
                'user_id' => $users->random()->id,
                'invoice_id' => $invoices->random()->id,
                'amount' => 75.00,
                'reason' => 'Accidental purchase, customer meant to buy different plan',
                'status' => 'pending',
                'notes' => 'Customer wants to upgrade to higher tier plan instead',
            ],
        ];

        foreach ($refundData as $data) {
            // Ensure the refund amount doesn't exceed the invoice amount
            $invoice = Invoice::find($data['invoice_id']);
            if ($invoice && $data['amount'] > $invoice->total_amount) {
                $data['amount'] = $invoice->total_amount;
            }
            
            Refund::create($data);
        }

        $this->command->info('Refund seeder completed successfully!');
    }
}