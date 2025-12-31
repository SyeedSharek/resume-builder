<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Software Development',
            'Data Science & Analytics',
            'Digital Marketing',
            'Design & Creative',
            'Product Management',
            'Sales & Business Development',
            'Human Resources',
            'Finance & Accounting',
            'Customer Support',
            'Operations & Management',
            'Engineering',
            'Healthcare',
            'Education & Training',
            'Legal',
            'Consulting',
            'Research & Development',
            'Quality Assurance',
            'DevOps & Infrastructure',
            'Cybersecurity',
            'Project Management'
        ];

        foreach ($categories as $category) {
            JobCategory::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'description' => 'Jobs in ' . $category
            ]);
        }
    }
}