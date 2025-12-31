<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserPreference;

class UserPreferenceSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\UserPreferenceFactory')) {
            UserPreference::factory(30)->create();
        }
    }
}