<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SkillSeeder extends Seeder
{
    /**
     * Seed skills grouped by category.
     *
     * Ensures there is a user with id = 1 and creates at least two realistic skills
     * for every category of type 'skill', assigning them to user_id = 1.
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Ensure user with id = 1 exists (create if missing).
            $user = User::firstOrCreate(
                ['id' => 1],
                [
                    'name'     => 'Admin User',
                    'email'    => 'wrappernetwork@gmail.com',
                    'password' => Hash::make('password'),
                ]
            );

            $categories = Category::where('type', 'skill')->get();

            foreach ($categories as $category) {
                $skills = $categorySkills[$category->name] ?? ['General Skill', 'Additional Skill'];

                foreach ($skills as $name) {
                    Skill::updateOrCreate(
                        ['name' => $name, 'category_id' => $category->id],
                        [
                            'user_id'     => $user->id,
                            'proficiency' => Arr::random(['beginner', 'intermediate', 'advanced', 'expert']),
                            'description' => "Seeded skill '{$name}' for category '{$category->name}'.",
                        ]
                    );
                }
            }
        });
    }
}
