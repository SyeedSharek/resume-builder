<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobListingSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        $jobCategories = JobCategory::all();
        $jobTypes = JobType::all();

        $jobData = [
            [
                'title' => 'Senior Full Stack Developer',
                'description' => 'We are seeking a highly skilled Senior Full Stack Developer to join our innovative development team. You will be responsible for designing, developing, and maintaining scalable web applications using modern technologies.',
                'requirements' => 'Bachelor\'s degree in Computer Science or related field. 5+ years of experience in full-stack development. Strong proficiency in React, Node.js, and database technologies.',
                'responsibilities' => 'Develop and maintain web applications, collaborate with cross-functional teams, mentor junior developers, participate in code reviews, and contribute to technical architecture decisions.',
                'required_skills' => ['React', 'Node.js', 'TypeScript', 'PostgreSQL', 'AWS'],
                'preferred_skills' => ['Docker', 'Kubernetes', 'GraphQL', 'Redis'],
                'technologies' => ['JavaScript', 'Python', 'Git', 'CI/CD'],
                'experience_level' => 'senior',
                'min_experience_years' => 5,
                'max_experience_years' => 10,
                'salary_min' => 90000,
                'salary_max' => 130000,
            ],
            [
                'title' => 'Digital Marketing Manager',
                'description' => 'Join our marketing team as a Digital Marketing Manager to drive our online presence and lead generation efforts. You will develop and execute comprehensive digital marketing strategies.',
                'requirements' => 'Bachelor\'s degree in Marketing or related field. 3+ years of digital marketing experience. Proven track record in SEO, SEM, and social media marketing.',
                'responsibilities' => 'Develop marketing strategies, manage digital campaigns, analyze performance metrics, coordinate with design team, and optimize conversion rates.',
                'required_skills' => ['SEO', 'Google Ads', 'Social Media Marketing', 'Analytics'],
                'preferred_skills' => ['Content Marketing', 'Email Marketing', 'Marketing Automation'],
                'technologies' => ['Google Analytics', 'HubSpot', 'Facebook Ads Manager'],
                'experience_level' => 'mid',
                'min_experience_years' => 3,
                'max_experience_years' => 7,
                'salary_min' => 65000,
                'salary_max' => 85000,
            ],
            [
                'title' => 'UX/UI Designer',
                'description' => 'We are looking for a creative UX/UI Designer to enhance user experiences across our digital products. You will work closely with product managers and developers to create intuitive designs.',
                'requirements' => 'Bachelor\'s degree in Design or related field. 2+ years of UX/UI design experience. Proficiency in design tools and understanding of user-centered design principles.',
                'responsibilities' => 'Create wireframes and prototypes, conduct user research, design user interfaces, collaborate with development team, and maintain design systems.',
                'required_skills' => ['Figma', 'Adobe Creative Suite', 'Prototyping', 'User Research'],
                'preferred_skills' => ['Sketch', 'InVision', 'Principle', 'HTML/CSS'],
                'technologies' => ['Design Systems', 'Responsive Design', 'Accessibility'],
                'experience_level' => 'mid',
                'min_experience_years' => 2,
                'max_experience_years' => 5,
                'salary_min' => 70000,
                'salary_max' => 95000,
            ],
            [
                'title' => 'Data Scientist',
                'description' => 'Join our data team as a Data Scientist to extract insights from complex datasets and build predictive models that drive business decisions.',
                'requirements' => 'Master\'s degree in Data Science, Statistics, or related field. 3+ years of experience in data analysis and machine learning. Strong programming skills in Python or R.',
                'responsibilities' => 'Analyze large datasets, build machine learning models, create data visualizations, collaborate with stakeholders, and present findings to leadership.',
                'required_skills' => ['Python', 'Machine Learning', 'SQL', 'Statistics'],
                'preferred_skills' => ['TensorFlow', 'PyTorch', 'Spark', 'Tableau'],
                'technologies' => ['Jupyter', 'Git', 'Cloud Platforms', 'Big Data'],
                'experience_level' => 'mid',
                'min_experience_years' => 3,
                'max_experience_years' => 8,
                'salary_min' => 95000,
                'salary_max' => 140000,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'We are seeking a DevOps Engineer to streamline our development and deployment processes. You will work on infrastructure automation and continuous integration/deployment.',
                'requirements' => 'Bachelor\'s degree in Computer Science or related field. 4+ years of DevOps experience. Strong knowledge of cloud platforms and containerization.',
                'responsibilities' => 'Manage CI/CD pipelines, automate infrastructure, monitor system performance, ensure security compliance, and support development teams.',
                'required_skills' => ['AWS', 'Docker', 'Kubernetes', 'Terraform'],
                'preferred_skills' => ['Jenkins', 'Ansible', 'Prometheus', 'ELK Stack'],
                'technologies' => ['Linux', 'Bash', 'Python', 'Git'],
                'experience_level' => 'senior',
                'min_experience_years' => 4,
                'max_experience_years' => 8,
                'salary_min' => 100000,
                'salary_max' => 135000,
            ]
        ];

        $benefits = [
            'Health Insurance',
            'Dental Insurance',
            'Vision Insurance',
            '401(k) Matching',
            'Paid Time Off',
            'Remote Work Options',
            'Professional Development',
            'Flexible Schedule',
            'Stock Options',
            'Gym Membership',
            'Free Lunch',
            'Learning Budget'
        ];

        $workTypes = ['on-site', 'remote', 'hybrid'];
        $employmentTypes = ['full-time', 'part-time', 'contract'];
        $priorities = ['normal', 'high', 'urgent'];
        $statuses = ['active', 'draft', 'paused'];

        foreach ($companies as $company) {
            for ($i = 0; $i < 5; $i++) {
                $jobTemplate = $jobData[array_rand($jobData)];
                $workType = $workTypes[array_rand($workTypes)];
                
                JobListing::create([
                    'company_id' => $company->id,
                    'job_category_id' => $jobCategories->random()->id,
                    'job_type_id' => $jobTypes->random()->id,
                    'title' => $jobTemplate['title'],
                    'slug' => Str::slug($jobTemplate['title'] . '-' . $company->name . '-' . $i . '-' . time()),
                    'description' => $jobTemplate['description'],
                    'requirements' => $jobTemplate['requirements'],
                    'responsibilities' => $jobTemplate['responsibilities'],
                    'location' => $company->city . ', ' . $company->country,
                    'city' => $company->city,
                    'state' => $company->state,
                    'country' => $company->country,
                    'employment_type' => $employmentTypes[array_rand($employmentTypes)],
                    'work_type' => $workType,
                    'is_remote' => $workType === 'remote',
                    'experience_level' => $jobTemplate['experience_level'],
                    'min_experience_years' => $jobTemplate['min_experience_years'],
                    'max_experience_years' => $jobTemplate['max_experience_years'],
                    'required_skills' => $jobTemplate['required_skills'],
                    'preferred_skills' => $jobTemplate['preferred_skills'],
                    'technologies' => $jobTemplate['technologies'],
                    'salary_min' => $jobTemplate['salary_min'],
                    'salary_max' => $jobTemplate['salary_max'],
                    'salary_currency' => 'USD',
                    'salary_type' => 'yearly',
                    'salary_negotiable' => rand(0, 1),
                    'benefits' => array_slice($benefits, 0, rand(4, 8)),
                    'deadline' => now()->addDays(rand(30, 90)),
                    'positions_available' => rand(1, 3),
                    'application_instructions' => 'Please submit your resume and cover letter. Include portfolio links if applicable.',
                    'status' => $statuses[array_rand($statuses)],
                    'priority' => $priorities[array_rand($priorities)],
                    'is_featured' => rand(0, 4) === 0, // 20% chance
                    'is_urgent' => rand(0, 9) === 0, // 10% chance
                    'featured_until' => rand(0, 1) ? now()->addDays(rand(7, 30)) : null,
                    'meta_title' => $jobTemplate['title'] . ' - ' . $company->name,
                    'meta_description' => substr($jobTemplate['description'], 0, 160),
                    'tags' => array_merge($jobTemplate['required_skills'], [$jobTemplate['experience_level']]),
                    'views' => rand(50, 500),
                    'applications_count' => rand(0, 25),
                    'shortlisted_count' => rand(0, 5),
                    'hired_count' => rand(0, 2),
                    'published_at' => now()->subDays(rand(1, 30)),
                    'expires_at' => now()->addDays(rand(60, 120)),
                ]);
            }
        }
    }
}