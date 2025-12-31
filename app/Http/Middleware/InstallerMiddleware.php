<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InstallerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if application is already installed
        if (file_exists(base_path('installed.lock'))) {
            return redirect('/login');
        }

        return $next($request);
    }
}