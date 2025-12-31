<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OfferActivity;

class OfferActivitySeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\OfferActivityFactory')) {
            OfferActivity::factory(15)->create();
        }
    }
}