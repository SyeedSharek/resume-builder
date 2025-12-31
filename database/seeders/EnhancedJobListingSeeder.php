<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\Company;
use App\Models\JobCategory;
use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EnhancedJobListingSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();
        $jobCategories = JobCategory::all();
        $jobTypes = JobType::all();

        if ($companies->isEmpty() || $jobCategories->isEmpty() || $jobTypes->isEmpty()) {
            $this->command->warn('Please run CompanySeeder, JobCategorySeeder, and JobTypeSeeder first.');
            return;
        }

        $jobTemplates = [
            [
                'title' => 'Senior Full Stack Developer',
                'category' => 'Software Development',
                'description' => 'We are seeking a highly skilled Senior Full Stack Developer to join our innovative development team. You will be responsible for designing, developing, and maintaining scalable web applications using modern technologies. This role offers the opportunity to work on cutting-edge projects and mentor junior developers.',
                'requirements' => "• Bachelor's degree in Computer Science or related field\n• 5+ years of experience in full-stack development\n• Strong proficiency in React, Node.js, and database technologies\n• Experience with cloud platforms (AWS, Azure, or GCP)\n• Knowledge of DevOps practices and CI/CD pipelines\n• Excellent problem-solving and communication skills",
                'responsibilities' => "• Develop and maintain web applications using modern frameworks\n• Collaborate with cross-functional teams to define and implement new features\n• Mentor junior developers and conduct code reviews\n• Participate in technical architecture decisions\n• Optimize applications for maximum speed and scalability\n• Stay up-to-date with emerging technologies and industry trends",
                'required_skills' => ['React', 'Node.js', 'TypeScript', 'PostgreSQL', 'AWS', 'Docker', 'Git'],
                'preferred_skills' => ['Kubernetes', 'GraphQL', 'Redis', 'Microservices', 'TDD'],
                'technologies' => ['JavaScript', 'Python', 'REST APIs', 'CI/CD'],
                'experience_level' => 'senior',
                'min_experience_years' => 5,
                'max_experience_years' => 10,
                'salary_min' => 90000,
                'salary_max' => 130000,
                'employment_type' => 'full-time',
                'work_type' => 'hybrid'
            ],
            [
                'title' => 'Digital Marketing Manager',
                'category' => 'Digital Marketing',
                'description' => 'Join our marketing team as a Digital Marketing Manager to drive our online presence and lead generation efforts. You will develop and execute comprehensive digital marketing strategies across multiple channels to increase brand awareness and drive customer acquisition.',
                'requirements' => "• Bachelor's degree in Marketing, Communications, or related field\n• 3+ years of digital marketing experience\n• Proven track record in SEO, SEM, and social media marketing\n• Experience with marketing automation tools\n• Strong analytical skills and data-driven mindset\n• Excellent written and verbal communication skills",
                'responsibilities' => "• Develop and implement comprehensive digital marketing strategies\n• Manage and optimize paid advertising campaigns across multiple platforms\n• Create and manage content marketing initiatives\n• Analyze campaign performance and provide actionable insights\n• Collaborate with design and content teams\n• Monitor industry trends and competitor activities",
                'required_skills' => ['SEO', 'Google Ads', 'Social Media Marketing', 'Google Analytics', 'Content Marketing'],
                'preferred_skills' => ['HubSpot', 'Email Marketing', 'Marketing Automation', 'A/B Testing'],
                'technologies' => ['Google Analytics', 'Facebook Ads Manager', 'LinkedIn Ads', 'Mailchimp'],
                'experience_level' => 'mid',
                'min_experience_years' => 3,
                'max_experience_years' => 7,
                'salary_min' => 65000,
                'salary_max' => 85000,
                'employment_type' => 'full-time',
                'work_type' => 'remote'
            ],
            [
                'title' => 'UX/UI Designer',
                'category' => 'Design & Creative',
                'description' => 'We are looking for a creative UX/UI Designer to enhance user experiences across our digital products. You will work closely with product managers and developers to create intuitive, user-centered designs that solve complex problems and delight our users.',
                'requirements' => "• Bachelor's degree in Design, HCI, or related field\n• 2+ years of UX/UI design experience\n• Proficiency in design tools (Figma, Sketch, Adobe Creative Suite)\n• Strong understanding of user-centered design principles\n• Experience with user research and usability testing\n• Portfolio demonstrating design process and problem-solving skills",
                'responsibilities' => "• Create wireframes, prototypes, and high-fidelity designs\n• Conduct user research and usability testing\n• Collaborate with product and engineering teams\n• Maintain and evolve design systems\n• Present design concepts to stakeholders\n• Stay current with design trends and best practices",
                'required_skills' => ['Figma', 'Adobe Creative Suite', 'Prototyping', 'User Research', 'Wireframing'],
                'preferred_skills' => ['Sketch', 'InVision', 'Principle', 'HTML/CSS', 'After Effects'],
                'technologies' => ['Design Systems', 'Responsive Design', 'Accessibility', 'Usability Testing'],
                'experience_level' => 'mid',
                'min_experience_years' => 2,
                'max_experience_years' => 5,
                'salary_min' => 70000,
                'salary_max' => 95000,
                'employment_type' => 'full-time',
                'work_type' => 'hybrid'
            ],
            [
                'title' => 'Data Scientist',
                'category' => 'Data Science & Analytics',
                'description' => 'Join our data team as a Data Scientist to extract insights from complex datasets and build predictive models that drive business decisions. You will work with large-scale data to identify trends, patterns, and opportunities for business growth.',
                'requirements' => "• Master's degree in Data Science, Statistics, Computer Science, or related field\n• 3+ years of experience in data analysis and machine learning\n• Strong programming skills in Python or R\n• Experience with SQL and database technologies\n• Knowledge of statistical analysis and machine learning algorithms\n• Experience with data visualization tools",
                'responsibilities' => "• Analyze large datasets to identify trends and patterns\n• Build and deploy machine learning models\n• Create data visualizations and dashboards\n• Collaborate with stakeholders to understand business requirements\n• Present findings and recommendations to leadership\n• Maintain and improve existing data models",
                'required_skills' => ['Python', 'Machine Learning', 'SQL', 'Statistics', 'Data Visualization'],
                'preferred_skills' => ['TensorFlow', 'PyTorch', 'Spark', 'Tableau', 'AWS'],
                'technologies' => ['Jupyter', 'Git', 'Cloud Platforms', 'Big Data', 'ETL'],
                'experience_level' => 'mid',
                'min_experience_years' => 3,
                'max_experience_years' => 8,
                'salary_min' => 95000,
                'salary_max' => 140000,
                'employment_type' => 'full-time',
                'work_type' => 'remote'
            ],
            [
                'title' => 'DevOps Engineer',
                'category' => 'DevOps & Infrastructure',
                'description' => 'We are seeking a DevOps Engineer to streamline our development and deployment processes. You will work on infrastructure automation, continuous integration/deployment, and ensure the reliability and scalability of our systems.',
                'requirements' => "• Bachelor's degree in Computer Science, Engineering, or related field\n• 4+ years of DevOps experience\n• Strong knowledge of cloud platforms (AWS, Azure, or GCP)\n• Experience with containerization and orchestration\n• Proficiency in Infrastructure as Code\n• Knowledge of monitoring and logging tools",
                'responsibilities' => "• Design and manage CI/CD pipelines\n• Automate infrastructure provisioning and management\n• Monitor system performance and reliability\n• Ensure security compliance and best practices\n• Support development teams with deployment processes\n• Troubleshoot and resolve infrastructure issues",
                'required_skills' => ['AWS', 'Docker', 'Kubernetes', 'Terraform', 'Jenkins'],
                'preferred_skills' => ['Ansible', 'Prometheus', 'ELK Stack', 'GitLab CI', 'Helm'],
                'technologies' => ['Linux', 'Bash', 'Python', 'Git', 'Monitoring'],
                'experience_level' => 'senior',
                'min_experience_years' => 4,
                'max_experience_years' => 8,
                'salary_min' => 100000,
                'salary_max' => 135000,
                'employment_type' => 'full-time',
                'work_type' => 'hybrid'
            ],
            [
                'title' => 'Product Manager',
                'category' => 'Product Management',
                'description' => 'We are looking for an experienced Product Manager to drive the strategy and execution of our product roadmap. You will work cross-functionally to define product requirements, prioritize features, and ensure successful product launches.',
                'requirements' => "• Bachelor's degree in Business, Engineering, or related field\n• 4+ years of product management experience\n• Strong analytical and problem-solving skills\n• Experience with agile development methodologies\n• Excellent communication and leadership skills\n• Data-driven approach to decision making",
                'responsibilities' => "• Define and execute product strategy and roadmap\n• Gather and prioritize product requirements\n• Work closely with engineering and design teams\n• Conduct market research and competitive analysis\n• Define and track key product metrics\n• Communicate product vision to stakeholders",
                'required_skills' => ['Product Strategy', 'Agile', 'Data Analysis', 'User Research', 'Roadmapping'],
                'preferred_skills' => ['SQL', 'A/B Testing', 'Wireframing', 'Jira', 'Confluence'],
                'technologies' => ['Analytics Tools', 'Project Management', 'Prototyping', 'User Testing'],
                'experience_level' => 'senior',
                'min_experience_years' => 4,
                'max_experience_years' => 8,
                'salary_min' => 110000,
                'salary_max' => 150000,
                'employment_type' => 'full-time',
                'work_type' => 'hybrid'
            ],
            [
                'title' => 'Frontend Developer',
                'category' => 'Software Development',
                'description' => 'Join our frontend team to build beautiful, responsive, and performant user interfaces. You will work with modern JavaScript frameworks and collaborate with designers to bring mockups to life.',
                'requirements' => "• Bachelor's degree in Computer Science or related field\n• 2+ years of frontend development experience\n• Strong proficiency in JavaScript, HTML, and CSS\n• Experience with modern frontend frameworks\n• Knowledge of responsive design principles\n• Understanding of web performance optimization",
                'responsibilities' => "• Develop responsive web applications using modern frameworks\n• Collaborate with designers to implement UI/UX designs\n• Optimize applications for maximum speed and scalability\n• Write clean, maintainable, and testable code\n• Participate in code reviews and team meetings\n• Stay up-to-date with frontend technologies and trends",
                'required_skills' => ['JavaScript', 'React', 'HTML', 'CSS', 'Responsive Design'],
                'preferred_skills' => ['TypeScript', 'Vue.js', 'Sass', 'Webpack', 'Jest'],
                'technologies' => ['Git', 'NPM', 'REST APIs', 'Browser DevTools'],
                'experience_level' => 'junior',
                'min_experience_years' => 2,
                'max_experience_years' => 5,
                'salary_min' => 60000,
                'salary_max' => 85000,
                'employment_type' => 'full-time',
                'work_type' => 'remote'
            ],
            [
                'title' => 'Cybersecurity Analyst',
                'category' => 'Cybersecurity',
                'description' => 'We are seeking a Cybersecurity Analyst to protect our organization from cyber threats. You will monitor security systems, investigate incidents, and implement security measures to safeguard our digital assets.',
                'requirements' => "• Bachelor's degree in Cybersecurity, Computer Science, or related field\n• 3+ years of cybersecurity experience\n• Knowledge of security frameworks and compliance standards\n• Experience with security tools and technologies\n• Strong analytical and problem-solving skills\n• Relevant security certifications preferred",
                'responsibilities' => "• Monitor security systems and investigate alerts\n• Conduct vulnerability assessments and penetration testing\n• Develop and implement security policies and procedures\n• Respond to security incidents and breaches\n• Provide security awareness training to employees\n• Stay current with emerging threats and security trends",
                'required_skills' => ['Network Security', 'Incident Response', 'Vulnerability Assessment', 'SIEM', 'Compliance'],
                'preferred_skills' => ['Penetration Testing', 'Forensics', 'Risk Assessment', 'Cloud Security'],
                'technologies' => ['Firewalls', 'IDS/IPS', 'Antivirus', 'Encryption', 'Security Frameworks'],
                'experience_level' => 'mid',
                'min_experience_years' => 3,
                'max_experience_years' => 7,
                'salary_min' => 80000,
                'salary_max' => 110000,
                'employment_type' => 'full-time',
                'work_type' => 'on-site'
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
            'Learning Budget',
            'Conference Attendance',
            'Mental Health Support',
            'Parental Leave',
            'Life Insurance',
            'Disability Insurance',
            'Transportation Allowance',
            'Home Office Setup',
            'Team Building Events'
        ];

        $priorities = ['normal', 'high', 'urgent'];
        $statuses = ['active', 'draft'];

        foreach ($companies as $company) {
            // Create 3-8 jobs per company
            $jobCount = rand(3, 8);
            
            for ($i = 0; $i < $jobCount; $i++) {
                $template = $jobTemplates[array_rand($jobTemplates)];
                
                // Find matching category
                $category = $jobCategories->where('name', $template['category'])->first();
                if (!$category) {
                    $category = $jobCategories->random();
                }
                
                $jobType = $jobTypes->random();
                
                // Add some variation to the job title
                $titleVariations = [
                    'Senior ' . $template['title'],
                    'Junior ' . $template['title'],
                    $template['title'],
                    $template['title'] . ' - ' . $company->city,
                    'Lead ' . $template['title']
                ];
                
                $finalTitle = $titleVariations[array_rand($titleVariations)];
                
                // Adjust experience level and salary based on title
                $experienceLevel = $template['experience_level'];
                $salaryMin = $template['salary_min'];
                $salaryMax = $template['salary_max'];
                
                if (str_contains($finalTitle, 'Junior')) {
                    $experienceLevel = 'junior';
                    $salaryMin = $template['salary_min'] * 0.7;
                    $salaryMax = $template['salary_max'] * 0.8;
                } elseif (str_contains($finalTitle, 'Lead')) {
                    $experienceLevel = 'lead';
                    $salaryMin = $template['salary_min'] * 1.2;
                    $salaryMax = $template['salary_max'] * 1.3;
                }
                
                JobListing::create([
                    'company_id' => $company->id,
                    'job_category_id' => $category->id,
                    'job_type_id' => $jobType->id,
                    'title' => $finalTitle,
                    'slug' => Str::slug($finalTitle . '-' . $company->name . '-' . time() . '-' . $i),
                    'description' => $template['description'],
                    'requirements' => $template['requirements'],
                    'responsibilities' => $template['responsibilities'],
                    'location' => $company->city . ', ' . $company->country,
                    'city' => $company->city,
                    'state' => $company->state,
                    'country' => $company->country,
                    'employment_type' => $template['employment_type'],
                    'work_type' => $template['work_type'],
                    'is_remote' => $template['work_type'] === 'remote',
                    'experience_level' => $experienceLevel,
                    'min_experience_years' => $template['min_experience_years'],
                    'max_experience_years' => $template['max_experience_years'],
                    'required_skills' => $template['required_skills'],
                    'preferred_skills' => $template['preferred_skills'],
                    'technologies' => $template['technologies'],
                    'salary_min' => $salaryMin,
                    'salary_max' => $salaryMax,
                    'salary_currency' => 'USD',
                    'salary_type' => 'yearly',
                    'salary_negotiable' => rand(0, 1),
                    'benefits' => array_slice($benefits, 0, rand(6, 12)),
                    'deadline' => now()->addDays(rand(30, 90)),
                    'positions_available' => rand(1, 3),
                    'application_instructions' => 'Please submit your resume and cover letter. Include portfolio links if applicable. We are an equal opportunity employer.',
                    'status' => $statuses[array_rand($statuses)],
                    'priority' => $priorities[array_rand($priorities)],
                    'is_featured' => rand(0, 4) === 0, // 20% chance
                    'is_urgent' => rand(0, 9) === 0, // 10% chance
                    'featured_until' => rand(0, 1) ? now()->addDays(rand(7, 30)) : null,
                    'meta_title' => $finalTitle . ' - ' . $company->name . ' | Job Opportunities',
                    'meta_description' => Str::limit($template['description'], 160),
                    'tags' => array_merge($template['required_skills'], [$experienceLevel, $template['work_type']]),
                    'views' => rand(50, 1000),
                    'applications_count' => rand(0, 50),
                    'shortlisted_count' => rand(0, 10),
                    'hired_count' => rand(0, 3),
                    'published_at' => now()->subDays(rand(1, 60)),
                    'expires_at' => now()->addDays(rand(30, 120)),
                ]);
            }
        }
        
        $this->command->info('Enhanced job listings created successfully!');
    }
}