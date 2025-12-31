<?php
namespace Database\Seeders;

use App\Models\Offer;
use App\Models\JobApplication;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $applications = JobApplication::where('status', 'shortlisted')->take(15)->get();
        $statuses = ['pending', 'accepted', 'rejected', 'withdrawn'];
        
        foreach ($applications as $application) {
            Offer::create([
                'job_application_id' => $application->id,
                'salary' => rand(50000, 120000),
                'start_date' => now()->addDays(rand(7, 30)),
                'expiry_date' => now()->addDays(rand(3, 14)),
                'benefits' => 'Health insurance, dental coverage, 401k matching, flexible work hours, remote work options',
                'terms' => 'Full-time employment, 90-day probation period, standard company policies apply',
                'notes' => 'Competitive salary package with excellent growth opportunities',
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 15))
            ]);
        }
    }
}
