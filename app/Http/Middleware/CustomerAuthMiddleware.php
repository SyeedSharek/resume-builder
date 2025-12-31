<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Use the default guard (configured in [`config/auth.php`](config/auth.php:16))
        // so we don't need explicit guard calls here.
        if (Auth::check()) {
            return $next($request);
        }

        return redirect()->route('login');
    }
}
