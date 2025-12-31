<?php

namespace Database\Seeders;

use App\Models\CertificateIssue;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CertificateIssueSeeder extends Seeder
{
    public function run(): void
    {
        // Get course enrollments
        $enrollments = CourseEnrollment::with(['course', 'user'])->get();
        
        // Create certificates for some enrollments
        $selectedEnrollments = $enrollments->random(min(20, $enrollments->count()));
        
        foreach ($selectedEnrollments as $enrollment) {
            $status = ['pending', 'issued', 'revoked'][rand(0, 2)];
            $issuedAt = $status === 'issued' ? now()->subDays(rand(1, 30)) : null;
            
            CertificateIssue::create([
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
                'certificate_path' => 'certificates/' . Str::uuid() . '.pdf',
                'certificate_number' => 'CERT-' . strtoupper(Str::random(8)),
                'status' => $status,
                'issued_at' => $issuedAt,
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(0, 30))
            ]);
        }
    }
}