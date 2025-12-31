<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SecurityLog;

class SecurityLogSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\SecurityLogFactory')) {
            SecurityLog::factory(40)->create();
        }
    }
}