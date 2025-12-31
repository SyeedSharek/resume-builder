<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseCategory;
use Illuminate\Support\Str;

class CourseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Programming Languages', 'icon' => 'fas fa-code'],
            ['name' => 'Web Development', 'icon' => 'fas fa-globe'],
            ['name' => 'Mobile App Development', 'icon' => 'fas fa-mobile-alt'],
            ['name' => 'Data Science & Machine Learning', 'icon' => 'fas fa-brain'],
            ['name' => 'Cloud Computing & DevOps', 'icon' => 'fas fa-cloud'],
            ['name' => 'Cybersecurity', 'icon' => 'fas fa-shield-alt'],
            ['name' => 'Game Development', 'icon' => 'fas fa-gamepad'],
            ['name' => 'Software Engineering', 'icon' => 'fas fa-cogs'],
            ['name' => 'Databases', 'icon' => 'fas fa-database'],
            ['name' => 'Design & UX/UI', 'icon' => 'fas fa-paint-brush'],
        ];

        foreach ($categories as $category) {
            CourseCategory::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => 'Courses related to ' . $category['name'],
                'icon' => $category['icon'],
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
            ]);
        }
    }
}