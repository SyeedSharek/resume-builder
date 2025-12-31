<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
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
        $roleName = null;
        if (method_exists($user, 'role') && $user->role) {
            $roleName = $user->role->name;
        }

        if ($roleName !== 'customer') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Forbidden. Customers only.'], 403);
            }
            abort(403, 'Forbidden. Customers only.');
        }

        return $next($request);
    }
}