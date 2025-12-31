<?php
namespace Database\Seeders;

use App\Models\CoverLetter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CoverLetterSeeder extends Seeder
{
    public function run(): void
    {
        $users    = User::where('role_id', 2)->get();
        $statuses = ['draft', 'sent', 'archived'];

        $introTemplates = [
            'I am excited to apply for the :position position at :company. With my experience in :skill, I am confident I can make a significant contribution to your team.',
            'Please accept this letter as my formal application for the :position role at :company. I bring a proven record of success in :skill and a passion for innovation.',
            'I am writing to express my interest in the :position role at :company. My background in :skill aligns well with the requirements of this role.',
        ];

        $count = 0; // ✅ initialize counter

        foreach ($users as $user) {
            foreach ($statuses as $status) {
                $company  = fake()->company();
                $position = fake()->jobTitle();
                $skill    = fake()->word();
                $intro    = str_replace(
                    [':position', ':company', ':skill'],
                    [$position, $company, $skill],
                    $introTemplates[array_rand($introTemplates)]
                );

                CoverLetter::create([
                    'user_id' => $user->id,
                    'title'   => 'Cover Letter - ' . Str::title($status),
                    'content' => $intro . "\n\n" . fake()->paragraphs(2, true) .
                    "\n\nThank you for considering my application.\n\nSincerely,\n{$user->name}",
                    'company_name' => $company,
                    'position'     => $position,
                    'template_id'  => 1,
                    'is_active'    => true,
                    'status'       => $status,
                ]);

                $count++; // ✅ count every created letter
            }
        }

        $this->command->info("Created {$count} cover letters.");
    }
}
