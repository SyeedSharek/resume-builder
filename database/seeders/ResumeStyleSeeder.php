<?php

namespace Database\Seeders;

use App\Models\ResumeStyle;
use Illuminate\Database\Seeder;

class ResumeStyleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ResumeStyle::factory()->count(5)->create();
    }
}