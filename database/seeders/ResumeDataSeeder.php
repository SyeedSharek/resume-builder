<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resume;
use App\Models\ResumeEducation;
use App\Models\ResumeExperience;
use App\Models\ResumeSkill;
use App\Models\ResumeProject;
use App\Models\ResumeCertification;
use App\Models\ResumeLanguage;
use App\Models\ResumeAward;
use App\Models\ResumeReference;
use App\Models\ResumePublication;
use App\Models\ResumeVolunteering;
use App\Models\ResumeHobby;
use Carbon\Carbon;

class ResumeDataSeeder extends Seeder
{
    public function run(): void
    {
        $resume = Resume::find(1);
        if (!$resume) {
            $resume = Resume::create([
                'user_id' => 2,
                'template_id' => 1,
                'title' => 'Software Developer Resume',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1234567890',
                'address' => '123 Main St',
                'city' => 'New York',
                'country' => 'USA',
                'summary' => 'Experienced software developer with 5+ years in web development.',
                'status' => 'completed'
            ]);
        }

        // Educations
        ResumeEducation::create([
            'resume_id' => $resume->id,
            'institution' => 'University of Technology',
            'degree' => 'Bachelor of Science',
            'field_of_study' => 'Computer Science',
            'start_date' => '2016-09-01',
            'end_date' => '2020-06-30',
            'grade' => '3.8 GPA'
        ]);

        // Experiences
        ResumeExperience::create([
            'resume_id' => $resume->id,
            'job_title' => 'Senior Software Developer',
            'company_name' => 'Tech Corp',
            'location' => 'New York, NY',
            'start_date' => '2022-01-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Leading development of web applications using React and Node.js'
        ]);

        // Skills
        $skills = [
            ['name' => 'JavaScript', 'level' => 'expert', 'category' => 'technical', 'proficiency' => 95],
            ['name' => 'React', 'level' => 'advanced', 'category' => 'technical', 'proficiency' => 90],
            ['name' => 'Node.js', 'level' => 'advanced', 'category' => 'technical', 'proficiency' => 85],
            ['name' => 'Communication', 'level' => 'advanced', 'category' => 'soft', 'proficiency' => 88]
        ];
        foreach ($skills as $skill) {
            ResumeSkill::create(array_merge($skill, ['resume_id' => $resume->id]));
        }

        // Projects
        ResumeProject::create([
            'resume_id' => $resume->id,
            'title' => 'E-commerce Platform',
            'role' => 'Lead Developer',
            'start_date' => '2023-01-01',
            'end_date' => '2023-06-30',
            'description' => 'Built a full-featured e-commerce platform',
            'technologies' => json_encode(['React', 'Node.js', 'MongoDB'])
        ]);

        // Certifications
        ResumeCertification::create([
            'resume_id' => $resume->id,
            'name' => 'AWS Certified Developer',
            'issuing_organization' => 'Amazon Web Services',
            'issue_date' => '2023-03-15',
            'expiration_date' => '2026-03-15',
            'credential_id' => 'AWS-DEV-2023-001'
        ]);

        // Languages
        $languages = [
            ['name' => 'English', 'proficiency' => 'native'],
            ['name' => 'Spanish', 'proficiency' => 'conversational'],
            ['name' => 'French', 'proficiency' => 'basic']
        ];
        foreach ($languages as $language) {
            ResumeLanguage::create(array_merge($language, ['resume_id' => $resume->id]));
        }

        // Awards
        ResumeAward::create([
            'resume_id' => $resume->id,
            'title' => 'Employee of the Year',
            'issuer' => 'Tech Corp',
            'date' => '2023-12-01',
            'description' => 'Recognized for outstanding performance and leadership'
        ]);

        // References
        ResumeReference::create([
            'resume_id' => $resume->id,
            'name' => 'Jane Smith',
            'title' => 'Engineering Manager',
            'company' => 'Tech Corp',
            'email' => 'jane.smith@techcorp.com',
            'phone' => '+1987654321',
            'relationship' => 'supervisor'
        ]);

        // Publications
        ResumePublication::create([
            'resume_id' => $resume->id,
            'title' => 'Modern Web Development Practices',
            'publisher' => 'Tech Journal',
            'publication_date' => '2023-08-15',
            'url' => 'https://techjournal.com/modern-web-dev',
            'description' => 'Article about best practices in modern web development'
        ]);

        // Volunteering
        ResumeVolunteering::create([
            'resume_id' => $resume->id,
            'organization' => 'Code for Good',
            'role' => 'Volunteer Developer',
            'start_date' => '2022-06-01',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Developing websites for non-profit organizations'
        ]);

        // Hobbies
        $hobbies = [
            ['name' => 'Photography', 'description' => 'Landscape and portrait photography'],
            ['name' => 'Chess', 'description' => 'Competitive chess player'],
            ['name' => 'Hiking', 'description' => 'Weekend hiking and outdoor activities']
        ];
        foreach ($hobbies as $hobby) {
            ResumeHobby::create(array_merge($hobby, ['resume_id' => $resume->id]));
        }
    }
}