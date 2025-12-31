<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       // Use the application's default guard (configured in [`config/auth.php`](config/auth.php:16))
       // so explicit guard('customer') calls are no longer needed.
       if (!auth()->check()) {
            // If the request expects JSON (AJAX/fetch), return a 401 JSON response
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Session expired. Please log in again.'], 401);
            }
 
            // For normal browser requests, redirect to login
            return redirect()->route('login')->with('error', 'Please login first.');
        }
 
        return $next($request);
    }
}
