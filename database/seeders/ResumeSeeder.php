<?php

namespace Database\Seeders;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResumeSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        Resume::create([
            'user_id' => $user->id,
            'template_id' => null,
            'title' => 'Software Engineer Resume',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '123-456-7890',
            'address' => '123 Tech Street',
            'city' => 'San Francisco',
            'country' => 'USA',
            'postal_code' => '94105',
            'linkedin_url' => 'https://linkedin.com/in/johndoe',
            'website_url' => 'https://johndoe.dev',
            'summary' => 'Experienced software engineer with a passion for building scalable applications.',
            'profile_image' => null,
            'status' => 'published',
            'custom_sections' => null,
            'view_count' => 0,
            'is_public' => true,
            'share_token' => 'Kvx86MvatYmoEVcTLlR17rIjbd8xwX5a',
        ]);

        Resume::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);
    }
}