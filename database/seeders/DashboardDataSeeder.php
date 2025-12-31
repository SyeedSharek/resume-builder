<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Resume;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Todo;
use App\Models\CalendarEvent;
use App\Models\Profile;
use Carbon\Carbon;

class DashboardDataSeeder extends Seeder
{
    public function run(): void
    {
        // Find or create a test user
        $user = User::where('email', 'customer@example.com')->first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'John Doe',
                'email' => 'customer@example.com',
                'password' => bcrypt('password'),
                'role_id' => 2, // Customer role
                'status' => 'active'
            ]);
        }

        // Create profile
        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '+1234567890',
                'address_line_1' => '123 Main St',
                'city' => 'New York',
                'state' => 'NY',
                'country' => 'USA',
                'postal_code' => '10001',
                'summary' => 'Experienced software developer with 5+ years in web development.',
                'current_job_title' => 'Senior Software Developer',
                'current_company' => 'Tech Corp',
                'total_experience_years' => 5,
                'completion_percentage' => 85
            ]
        );

        // Create sample resumes
        $resumes = [
            ['title' => 'Software Developer Resume', 'first_name' => 'John', 'last_name' => 'Doe'],
            ['title' => 'Full Stack Developer CV', 'first_name' => 'John', 'last_name' => 'Doe'],
            ['title' => 'Senior Developer Resume', 'first_name' => 'John', 'last_name' => 'Doe'],
        ];

        foreach ($resumes as $resumeData) {
            Resume::create([
                'user_id' => $user->id,
                'title' => $resumeData['title'],
                'first_name' => $resumeData['first_name'],
                'last_name' => $resumeData['last_name'],
                'email' => $user->email,
                'status' => 'draft',
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now()->subDays(rand(0, 5)),
            ]);
        }

        // Create sample experiences
        $experiences = [
            [
                'job_title' => 'Senior Software Developer',
                'company_name' => 'Tech Corp',
                'location' => 'New York, NY',
                'start_date' => '2022-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Leading development of web applications using React and Node.js',
                'employment_type' => 'Full-time'
            ],
            [
                'job_title' => 'Software Developer',
                'company_name' => 'StartupXYZ',
                'location' => 'San Francisco, CA',
                'start_date' => '2020-06-01',
                'end_date' => '2021-12-31',
                'is_current' => false,
                'description' => 'Developed and maintained web applications using PHP and Laravel',
                'employment_type' => 'Full-time'
            ]
        ];

        foreach ($experiences as $expData) {
            Experience::create(array_merge($expData, ['user_id' => $user->id]));
        }

        // Create sample projects
        $projects = [
            [
                'title' => 'E-commerce Platform',
                'role' => 'Lead Developer',
                'start_date' => '2023-01-01',
                'end_date' => '2023-06-30',
                'description' => 'Built a full-featured e-commerce platform with payment integration',
                'technologies' => json_encode(['React', 'Node.js', 'MongoDB']),
                'status' => 'completed'
            ],
            [
                'title' => 'Task Management App',
                'role' => 'Full Stack Developer',
                'start_date' => '2022-08-01',
                'end_date' => '2022-12-31',
                'description' => 'Developed a collaborative task management application',
                'technologies' => json_encode(['Vue.js', 'Laravel', 'MySQL']),
                'status' => 'completed'
            ]
        ];

        foreach ($projects as $projectData) {
            Project::create(array_merge($projectData, ['user_id' => $user->id]));
        }

        // Create sample todos
        $todos = [
            [
                'title' => 'Update LinkedIn profile',
                'description' => 'Add recent work experience and skills',
                'priority' => 'high',
                'due_date' => Carbon::now()->addDays(3),
                'is_completed' => false
            ],
            [
                'title' => 'Apply to Google job posting',
                'description' => 'Submit application for Senior Developer position',
                'priority' => 'high',
                'due_date' => Carbon::now()->addDays(5),
                'is_completed' => false
            ],
            [
                'title' => 'Prepare for technical interview',
                'description' => 'Review algorithms and system design concepts',
                'priority' => 'medium',
                'due_date' => Carbon::now()->addDays(7),
                'is_completed' => false
            ],
            [
                'title' => 'Update resume with new skills',
                'description' => 'Add React Native and TypeScript skills',
                'priority' => 'medium',
                'due_date' => Carbon::now()->addDays(2),
                'is_completed' => true,
                'completed_at' => Carbon::now()->subDays(1)
            ]
        ];

        foreach ($todos as $todoData) {
            Todo::create(array_merge($todoData, ['user_id' => $user->id]));
        }

        // Create sample calendar events
        $events = [
            [
                'title' => 'Technical Interview - TechCorp',
                'description' => 'Final round interview for Senior Developer position',
                'start_date' => Carbon::now()->addDays(3)->setTime(14, 0),
                'end_date' => Carbon::now()->addDays(3)->setTime(15, 30),
                'type' => 'interview',
                'color' => '#dc3545'
            ],
            [
                'title' => 'Resume Review Session',
                'description' => 'Review and update resume with career counselor',
                'start_date' => Carbon::now()->addDays(5)->setTime(10, 0),
                'end_date' => Carbon::now()->addDays(5)->setTime(11, 0),
                'type' => 'meeting',
                'color' => '#0d6efd'
            ],
            [
                'title' => 'Job Application Deadline',
                'description' => 'Submit application for Microsoft position',
                'start_date' => Carbon::now()->addDays(7)->setTime(23, 59),
                'end_date' => null,
                'type' => 'deadline',
                'color' => '#fd7e14',
                'all_day' => true
            ],
            [
                'title' => 'Networking Event',
                'description' => 'Tech meetup at downtown conference center',
                'start_date' => Carbon::now()->addDays(10)->setTime(18, 0),
                'end_date' => Carbon::now()->addDays(10)->setTime(21, 0),
                'type' => 'other',
                'color' => '#198754'
            ]
        ];

        foreach ($events as $eventData) {
            CalendarEvent::create(array_merge($eventData, ['user_id' => $user->id]));
        }
    }
}