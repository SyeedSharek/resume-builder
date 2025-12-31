<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;

class TestRoute extends Command
{
    protected $signature = 'test:route {url}';
    protected $description = 'Test a specific route';

    public function handle()
    {
        $url = $this->argument('url');
        
        try {
            $response = $this->call('GET', $url);
            $this->info("✓ Route accessible: {$url}");
        } catch (\Exception $e) {
            $this->error("✗ Route error: " . $e->getMessage());
        }
    }
}