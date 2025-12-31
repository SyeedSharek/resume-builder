<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Question about Resume Builder',
            'message' => 'I would like to know more about your AI-powered resume builder features.',
            'status' => 'unread',
        ]);

        ContactMessage::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'subject' => 'Job Marketplace Inquiry',
            'message' => 'How can I post jobs on your platform?',
            'status' => 'read',
        ]);
    }
}