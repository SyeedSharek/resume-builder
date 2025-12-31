<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and companies to link to
        $user = User::first() ?? User::factory()->create();
        $company = Company::first() ?? Company::factory()->create();

        Review::factory()->count(10)->create([
            'user_id' => $user->id,
            'company_id' => $company->id,
        ]);
    }
}