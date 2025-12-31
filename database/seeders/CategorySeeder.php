<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $typedCategories = [
            'skill'         => [
                'Programming Languages',
                'Frontend Development',
                'Backend Development',
                'Database Management',
                'Cloud & DevOps',
                'Data Science & Analytics',
                'AI & Machine Learning',
                'Cybersecurity',
                'Soft Skills',
                'Design & Creative',
            ],
            'job'           => [
                'Project Management',
                'Marketing & Sales',
                'Human Resources',
                'Finance & Accounting',
            ],
            'education'     => [
                'Education & Training',
            ],
            'certification' => [
                'Professional Certifications',
            ],
            'language'      => [
                'English',
                'Spanish',
                'French',
            ],
            'award'         => [
                'Honors & Awards',
            ],
            'project'       => [
                'Open Source Projects',
                'Academic Projects',
            ],
            'interest'      => [
                'Hobbies & Interests',
            ],
            'reference'     => [
                'Professional References',
            ],
            'volunteer'     => [
                'Volunteer Work',
            ],
            'other'         => [
                'Other',
            ],
        ];

        foreach ($typedCategories as $type => $names) {
            foreach ($names as $name) {
                Category::updateOrCreate(
                    ['name' => $name, 'type' => $type]
                );
            }
        }
    }
}
