<?php

namespace App\Console\Commands;

use Database\Seeders\TestEnrollmentSeeder;
use Illuminate\Console\Command;

class SeedTestData extends Command
{
    protected $signature = 'seed:test-data';
    protected $description = 'Seed test enrollment data for development';

    public function handle()
    {
        $this->info('Seeding test enrollment data...');
        
        $seeder = new TestEnrollmentSeeder();
        $seeder->run();
        
        $this->info('Test data seeded successfully!');
        return 0;
    }
}