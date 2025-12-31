<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InstructorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        $user = Auth::user();
        $roleName = $user->getRoleName();
        
        // If Spatie role doesn't exist, fall back to role_id
        if (!$roleName && $user->role_id) {
            $roleMap = [
                1 => 'admin',
                2 => 'customer', 
                3 => 'instructor',
                4 => 'vendor'
            ];
            $roleName = $roleMap[$user->role_id] ?? null;
        }

        if ($roleName !== 'instructor') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Forbidden. instructors only.'], 403);
            }
            abort(403, 'Forbidden. instructors only.');
        }

        return $next($request);
    }
}