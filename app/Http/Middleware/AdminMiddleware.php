<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Only allow users with the "admin" role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        $user = Auth::user();

        // If role relationship exists, check by name; otherwise fall back to role_id check.
        $roleName = null;
        if (method_exists($user, 'role') && $user->role) {
            $roleName = $user->role->name;
        }

        if ($roleName !== 'admin') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Forbidden. Admins only.'], 403);
            }

            abort(403, 'Forbidden. Admins only.');
        }

        return $next($request);
    }
}