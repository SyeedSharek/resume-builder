<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\User;
use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and blog categories to link to
        $user = User::first() ?? User::factory()->create();
        $blogCategory = BlogCategory::first() ?? BlogCategory::factory()->create();

        BlogPost::factory()->count(10)->create([
            'user_id' => $user->id,
            'blog_category_id' => $blogCategory->id,
        ]);
    }
}