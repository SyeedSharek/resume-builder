<?php

namespace Database\Seeders;

use App\Models\EmployeeReview;
use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;

class EmployeeReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and companies to link to
        $user = User::first() ?? User::factory()->create();
        $company = Company::first() ?? Company::factory()->create();

        EmployeeReview::factory()->count(10)->create([
            'user_id' => $user->id,
            'company_id' => $company->id,
        ]);
    }
}