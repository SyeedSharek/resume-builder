<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'category' => 'Web Development',
                'title' => 'Full-Stack Web Development with Laravel and Vue.js',
                'short_description' => 'Learn to build modern, full-stack web applications.',
                'description' => 'This comprehensive course covers everything you need to know to build professional web applications using the powerful combination of Laravel for the backend and Vue.js for the frontend.',
                'level' => 'Intermediate',
                'thumbnail' => 'assets/images/courses/vuejs.jpg',
                'duration' => 2700,
                'price' => 199.99,
                'discount_price' => 49.99,
            ],
            [
                'category' => 'Data Science & Machine Learning',
                'title' => 'Python for Data Science and Machine Learning Bootcamp',
                'short_description' => 'Master Python for data science and machine learning.',
                'description' => 'Go from beginner to expert in Python for data analysis, visualization, and machine learning. Covers libraries like NumPy, Pandas, Matplotlib, Scikit-learn, and more.',
                'level' => 'Beginner',
                'thumbnail' => 'assets/images/courses/phyton.jpg',
                'duration' => 1800,
                'price' => 149.99,
                'discount_price' => 39.99,
            ],
            [
                'category' => 'Mobile App Development',
                'title' => 'The Complete iOS App Development Bootcamp',
                'short_description' => 'Become a professional iOS developer with Swift and Xcode.',
                'description' => 'Learn to build beautiful and engaging iOS applications from scratch. This course covers Swift, Xcode, UI/UX design principles, and how to publish your app to the App Store.',
                'level' => 'Beginner',
                'thumbnail' => 'assets/images/courses/ios.png',
                'duration' => 3000,
                'price' => 249.99,
                'discount_price' => 59.99,
            ],
            [
                'category' => 'Cloud Computing & DevOps',
                'title' => 'AWS Certified Solutions Architect - Associate 2025',
                'short_description' => 'Prepare for and pass the AWS Certified Solutions Architect exam.',
                'description' => 'This course is designed to help you pass the AWS Certified Solutions Architect - Associate exam. It covers all the core AWS services and prepares you for real-world scenarios.',
                'level' => 'Intermediate',
                'thumbnail' => 'assets/images/courses/aws.jpg',
                'duration' => 1500,
                'price' => 129.99,
                'discount_price' => 29.99,
            ],
            [
                'category' => 'Cybersecurity',
                'title' => 'Ethical Hacking: From Beginner to Advanced',
                'short_description' => 'Learn ethical hacking and penetration testing.',
                'description' => 'This course will teach you the fundamentals of ethical hacking and penetration testing. You will learn how to find and exploit vulnerabilities in systems and networks.',
                'level' => 'All Levels',
                'thumbnail' => 'assets/images/courses/hacking.jpg',
                'duration' => 2100,
                'price' => 179.99,
                'discount_price' => 44.99,
            ],
            [
                'category' => 'Game Development',
                'title' => 'Unreal Engine 5 C++ Developer: Learn C++ & Make Video Games',
                'short_description' => 'Master C++ for game development with Unreal Engine 5.',
                'description' => 'Learn the fundamentals of C++ and apply them to game development in Unreal Engine 5. This course will take you from beginner to creating your own games.',
                'level' => 'Beginner',
                'thumbnail' => 'assets/images/courses/game.jpg',
                'duration' => 3600,
                'price' => 299.99,
                'discount_price' => 79.99,
            ],
            [
                'category' => 'Programming Languages',
                'title' => 'The Complete JavaScript Course 2025: From Zero to Expert!',
                'short_description' => 'Master JavaScript with projects, challenges, and theory.',
                'description' => 'The most comprehensive JavaScript course on the market. This course covers everything from the basics to advanced topics like asynchronous JavaScript, OOP, and modern features.',
                'level' => 'All Levels',
                'thumbnail' => 'assets/images/courses/javascript.jpg',
                'duration' => 3900,
                'price' => 299.99,
                'discount_price' => 79.99,
            ],
            [
                'category' => 'Databases',
                'title' => 'SQL - MySQL for Data Analytics and Business Intelligence',
                'short_description' => 'Become an expert in SQL and MySQL.',
                'description' => 'Learn how to use SQL and MySQL for data analysis and business intelligence. This course covers everything from basic queries to advanced topics like window functions and stored procedures.',
                'level' => 'All Levels',
                'thumbnail' => 'assets/images/courses/mysql.jpg',
                'duration' => 1200,
                'price' => 99.99,
                'discount_price' => 19.99,
            ],
            [
                'category' => 'Design & UX/UI',
                'title' => 'Figma UI/UX Design Essentials',
                'short_description' => 'Learn Figma for UI/UX design, from beginner to pro.',
                'description' => 'This course will teach you everything you need to know to design beautiful and user-friendly interfaces with Figma. You will learn about design principles, prototyping, and collaboration.',
                'level' => 'Beginner',
                'thumbnail' => 'assets/images/courses/figma.png',
                'duration' => 900,
                'price' => 79.99,
                'discount_price' => 14.99,
            ],
            [
                'category' => 'Software Engineering',
                'title' => 'Design Patterns in Java',
                'short_description' => 'Learn and apply the most common design patterns in Java.',
                'description' => 'This course covers the 23 Gang of Four design patterns. You will learn how to identify and apply these patterns to write more flexible, reusable, and maintainable code.',
                'level' => 'Intermediate',
                'thumbnail' => 'assets/images/courses/design.jpg',
                'duration' => 600,
                'price' => 69.99,
                'discount_price' => 12.99,
            ],
        ];

        foreach ($courses as $courseData) {
            $category = CourseCategory::where('name', $courseData['category'])->first();

            if ($category) {
                Course::create([
                    'course_category_id' => $category->id,
                    'instructor_id' => 3, // Assuming a user with ID 1 exists
                    'title' => $courseData['title'],
                    'slug' => Str::slug($courseData['title']),
                    'short_description' => $courseData['short_description'],
                    'description' => $courseData['description'],
                    'level' => $courseData['level'],
                    'thumbnail' => $courseData['thumbnail'] ?? null,
                    'duration' => $courseData['duration'],
                    'price' => $courseData['price'],
                    'discount_price' => $courseData['discount_price'],
                    'is_published' => true,
                    'created_by' => 1, // Assuming a user with ID 1 exists
                    'updated_by' => 1, // Assuming a user with ID 1 exists
                ]);
            }
        }
    }
}
