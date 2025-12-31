<?php

namespace Database\Seeders;

use App\Models\Resume;
use App\Models\User;
use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson@example.com',
        ]);

        $resume = Resume::factory()->create([
            'user_id' => $user->id,
            'title' => 'Project Manager Resume',
            'first_name' => 'Sarah',
            'last_name' => 'Johnson',
            'email' => 'sarah.johnson@example.com',
        ]);

        // Create a known certificate first with explicit order
        Certificate::create([
            'order' => 1,
            'user_id' => $user->id,
            'name' => 'PMP Certification',
            'issuing_organization' => 'Project Management Institute',
            'issue_date' => '2023-06-15',
            'expiration_date' => null,
            'credential_id' => 'PMP123456',
            'description' => 'Certified Project Management Professional with expertise in Agile methodologies.',
            'credential_url' => 'https://www.pmi.org/certification/pmp123456',
        ]);

        // Create additional certificates and increment order
        $count = 5;
        for ($i = 1; $i <= $count; $i++) {
            Certificate::factory()->create([
                'user_id' => $user->id,
                'order' => $i + 1,
            ]);
        }
    }
}