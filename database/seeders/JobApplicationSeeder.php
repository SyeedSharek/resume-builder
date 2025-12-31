<?php
namespace Database\Seeders;

use App\Models\JobApplication;
use App\Models\User;
use App\Models\JobListing;
use App\Models\Resume;
use App\Models\Role;
use Illuminate\Database\Seeder;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $customerRole = Role::where('name', 'customer')->first();
        $customers = User::where('role_id', $customerRole?->id)->get();
        
        if ($customers->isEmpty()) {
            $customers = User::limit(10)->get(); // Fallback to any users
        }
        
        $jobs = JobListing::all();
        $resumes = Resume::all();
        
        if ($jobs->isEmpty() || $resumes->isEmpty() || $customers->isEmpty()) {
            $this->command->info('Skipping JobApplicationSeeder: Missing required data (users, jobs, or resumes)');
            return;
        }
        
        $statuses = ['pending', 'reviewed', 'shortlisted', 'rejected', 'hired'];
        
        for ($i = 0; $i < 25; $i++) {
            JobApplication::create([
                'user_id' => $customers->random()->id,
                'job_id' => $jobs->random()->id,
                'resume_id' => $resumes->random()->id,
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 15))
            ]);
        }
    }
}
