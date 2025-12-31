<?php
namespace Database\Seeders;

use App\Models\Project;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // create a representative user and resume for demo data
        $user = User::factory()->create([
            'name'  => 'Jane Doe',
            'email' => 'jane.doe@example.com',
        ]);

        $resume = Resume::factory()->create([
            'user_id'    => $user->id,
            'title'      => 'Full Stack Developer Resume',
            'first_name' => 'Jane',
            'last_name'  => 'Doe',
            'email'      => 'jane.doe@example.com',
        ]);

        // flagship project with rich metadata
        Project::factory()->create([
            'user_id'      => $user->id,
            'title'        => 'E-Commerce Platform',
            'description'  => 'Led the design and implementation of a scalable e-commerce platform, including product catalog, order workflow, and payment integration.',
            'role'         => 'Lead Developer',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
            'start_date'   => '2023-01-01',
            'end_date'     => '2023-12-31',
            'status'       => 'completed',
            'link'         => 'https://example.com/ecommerce',
            'cover_image'  => 'projects/ecommerce-cover.jpg',
            'is_public'    => true,
        ]);

        // additional example projects with varied statuses for demonstration
        $examples = [
            [
                'title'        => 'Microservice Migration',
                'description'  => 'Split monolith into microservices to improve scalability and deployment velocity.',
                'role'         => 'Backend Engineer',
                'technologies' => ['PHP', 'Laravel', 'Docker', 'Redis'],
                'start_date'   => '2024-02-01',
                'status'       => 'in_progress',
                'is_public'    => false,
            ],
            [
                'title'        => 'Real-time Analytics Dashboard',
                'description'  => 'Built a dashboard to visualize real-time user metrics and KPIs.',
                'role'         => 'Full Stack Developer',
                'technologies' => ['Node.js', 'React', 'Postgres', 'Socket.IO'],
                'start_date'   => '2022-06-01',
                'end_date'     => '2022-11-15',
                'status'       => 'completed',
                'is_public'    => true,
            ],
            [
                'title'        => 'Internal Tools (HR)',
                'description'  => 'Developed internal HR tools to automate onboarding and reporting.',
                'role'         => 'Software Engineer',
                'technologies' => ['Laravel', 'Alpine.js', 'MySQL'],
                'start_date'   => '2021-09-01',
                'end_date'     => '2022-03-30',
                'status'       => 'completed',
                'is_public'    => false,
            ],
        ];

        foreach ($examples as $data) {
            Project::factory()->create(array_merge($data, [
                'user_id'      => $user->id,
                // ensure technologies stored as array when factory expects JSON/text input
                'technologies' => Arr::get($data, 'technologies', []),
            ]));
        }

        // generate a few generic projects using the factory for volume
        Project::factory()->count(4)->create([
            'user_id' => $user->id,
        ]);
    }
}
