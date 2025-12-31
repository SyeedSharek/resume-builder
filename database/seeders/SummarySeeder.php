<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Summary;

class SummarySeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\SummaryFactory')) {
            Summary::factory(30)->create();
        }
    }
}