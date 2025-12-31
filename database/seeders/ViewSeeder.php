<?php

namespace Database\Seeders;

use App\Models\View;
use App\Models\User;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class ViewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure there are users and blog posts to link to
        $user = User::first() ?? User::factory()->create();
        $blogPost = BlogPost::first() ?? BlogPost::factory()->create();

        View::factory()->count(20)->create([
            'user_id' => $user->id,
            'viewable_type' => BlogPost::class,
            'viewable_id' => $blogPost->id,
        ]);
    }
}