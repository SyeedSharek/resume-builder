<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssignmentSubmission;

class AssignmentSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        if (class_exists('Database\Factories\AssignmentSubmissionFactory')) {
            AssignmentSubmission::factory(20)->create();
        }
    }
}