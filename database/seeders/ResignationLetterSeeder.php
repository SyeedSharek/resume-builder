<?php
namespace Database\Seeders;

use App\Models\ResignationLetter;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResignationLetterSeeder extends Seeder
{
    public function run(): void
    {
        // Get all users with role_id = 2
        $users   = User::where('role_id', 2)->get();
        $reasons = [
            'I have accepted a new position that offers opportunities for professional growth.',
            'I am relocating to another city due to family commitments.',
            'I wish to pursue higher education to advance my career.',
            'I have decided to transition into a different industry that aligns with my long-term goals.',
            'I am seeking a better work–life balance and flexible schedule.',
            'I need to focus on personal health and well-being.',
            'I am starting my own business venture.',
        ];
        $statuses = ['draft', 'submitted', 'approved'];

        foreach ($users as $user) {
            foreach ($statuses as $status) {
                ResignationLetter::create([
                    'user_id'          => $user->id,
                    'title'            => 'Resignation Letter - ' . Str::title($status),
                    'company_name'     => fake()->company(),
                    'position'         => fake()->jobTitle(),
                    'manager_name'     => fake()->name(),
                    'resignation_date' => Carbon::now()->subDays(rand(1, 10))->toDateString(),
                    'last_working_day' => Carbon::now()->addDays(rand(15, 30))->toDateString(),
                    'reason'           => $reasons[array_rand($reasons)], // realistic reason
                    'content'          => fake()->paragraphs(3, true),
                    'status'           => $status,
                    'template_id'      => 1,
                    'is_active'        => true,
                ]);
            }
        }

        $this->command->info('Resignation letters seeded successfully.');
    }
}
