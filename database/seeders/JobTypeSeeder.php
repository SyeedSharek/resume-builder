<?php

namespace Database\Seeders;

use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'Full-time',
            'Part-time',
            'Contract',
            'Freelance',
            'Internship',
            'Temporary',
            'Remote',
            'Hybrid'
        ];

        foreach ($types as $type) {
            JobType::create([
                'name' => $type,
                'slug' => Str::slug($type),
                'description' => $type . ' employment type'
            ]);
        }
    }
}