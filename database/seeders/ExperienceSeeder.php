<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;
use App\Models\User;
use App\Models\Resume;
use Carbon\Carbon;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure there are users and resumes to link to
        $user = User::first() ?? User::factory()->create();
        $resume = Resume::first() ?? Resume::factory()->create(['user_id' => $user->id]);

        $experiences = [
            [
                'user_id' => $user->id,
                'resume_id' => $resume->id,
                'job_title' => 'Software Engineer',
                'company_name' => 'TechCorp Inc.',
                'location' => 'San Francisco, CA',
                'start_date' => Carbon::parse('2021-06-01'),
                'end_date' => null,
                'is_current' => true,
                'description' => 'Developed scalable web applications using Laravel and React. Led a team of 5 developers to deliver a customer-facing portal, improving user engagement by 30%.',
                'employment_type' => 'Full-time',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'resume_id' => $resume->id,
                'job_title' => 'Junior Developer',
                'company_name' => 'StartUp Solutions',
                'location' => 'New York, NY',
                'start_date' => Carbon::parse('2019-08-01'),
                'end_date' => Carbon::parse('2021-05-30'),
                'is_current' => false,
                'description' => 'Contributed to backend development using PHP and MySQL. Implemented RESTful APIs and optimized database queries, reducing load times by 20%.',
                'employment_type' => 'Full-time',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'resume_id' => $resume->id,
                'job_title' => 'Intern Developer',
                'company_name' => 'Innovate Tech',
                'location' => 'Boston, MA',
                'start_date' => Carbon::parse('2018-05-01'),
                'end_date' => Carbon::parse('2018-08-15'),
                'is_current' => false,
                'description' => 'Assisted in building a web-based dashboard using JavaScript and Bootstrap. Conducted bug fixes and wrote unit tests.',
                'employment_type' => 'Internship',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::create($experience);
        }
    }
}