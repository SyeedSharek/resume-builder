<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // Skip if no factory exists
        if (class_exists('Database\Factories\CustomerFactory')) {
            Customer::factory(50)->create();
        }
    }
}