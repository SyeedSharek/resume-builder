<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\Company;
use App\Models\JobCategory;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are companies and job categories to link to
        $company = Company::first() ?? Company::factory()->create();
        $jobCategory = JobCategory::first() ?? JobCategory::factory()->create();

        JobListing::factory()->count(10)->create([
            'company_id' => $company->id,
            'job_category_id' => $jobCategory->id,
        ]);
    }
}