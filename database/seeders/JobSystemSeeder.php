<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JobSystemSeeder extends Seeder
{
    /**
     * Run the job system database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Job System Seeding...');
        
        // Seed job categories first
        $this->command->info('📂 Seeding Job Categories...');
        $this->call(JobCategorySeeder::class);
        
        // Seed job types
        $this->command->info('🏷️ Seeding Job Types...');
        $this->call(JobTypeSeeder::class);
        
        // Seed companies (if not already seeded)
        $this->command->info('🏢 Seeding Companies...');
        $this->call(CompanySeeder::class);
        
        // Seed enhanced job listings
        $this->command->info('💼 Seeding Enhanced Job Listings...');
        $this->call(EnhancedJobListingSeeder::class);
        
        $this->command->info('✅ Job System Seeding Completed!');
        $this->command->info('');
        $this->command->info('📊 Summary:');
        $this->command->info('- Job Categories: ' . \App\Models\JobCategory::count());
        $this->command->info('- Job Types: ' . \App\Models\JobType::count());
        $this->command->info('- Companies: ' . \App\Models\Company::count());
        $this->command->info('- Job Listings: ' . \App\Models\JobListing::count());
        $this->command->info('');
        $this->command->info('🌐 You can now visit:');
        $this->command->info('- Job Listings: /customer/jobs');
        $this->command->info('- Job Details: /customer/jobs/{id}');
    }
}