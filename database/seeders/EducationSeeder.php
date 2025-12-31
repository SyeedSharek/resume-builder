<?php
namespace Database\Seeders;

use App\Models\Resume;
use App\Models\ResumeEducation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();
        $resume = Resume::first() ?? Resume::factory()->create(['user_id' => $user->id]);

        $educations = [
            [
                'resume_id' => $resume->id,
                'institution' => 'Harvard University',
                'degree' => 'Bachelor of Science',
                'field_of_study' => 'Computer Science',
                'start_date' => Carbon::parse('2018-09-01'),
                'end_date' => Carbon::parse('2022-05-30'),
                'grade' => '3.85 GPA',
                'description' => 'Graduated with honors, focused on machine learning and distributed systems.',
                'is_current' => false,
                'location' => 'Cambridge, MA',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'resume_id' => $resume->id,
                'institution' => 'Stanford University',
                'degree' => 'Master of Science',
                'field_of_study' => 'Artificial Intelligence',
                'start_date' => Carbon::parse('2022-09-01'),
                'end_date' => null,
                'grade' => null,
                'description' => 'Currently pursuing a master\'s degree with a focus on deep learning and NLP.',
                'is_current' => true,
                'location' => 'Stanford, CA',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        ResumeEducation::insert($educations);
    }
}