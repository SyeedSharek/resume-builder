<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Maximum attempts and decay minutes for rate limiting
    protected $maxAttempts = 5;
    protected $decayMinutes = 5;

    public function login()
    {
        // dd('LoginController@login called');
        // If already authenticated, redirect away from the login page
        if (Auth::check()) {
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
                $roleName = $roleMap[$user->role_id] ?? 'customer';
            }

            switch ($roleName) {
                case 'admin':
                    $redirectTo = route('admin.dashboard');
                    break;
                case 'customer':
                    $redirectTo = route('customer.dashboard');
                    break;
                case 'vendor':
                    $redirectTo = route('vendor.dashboard');
                    break;
                case 'instructor':
                    $redirectTo = route('instructor.dashboard');
                    break;
                default:
                    $redirectTo = route('customer.dashboard');
                    break;
            }

            Toastr::info('You are already logged in.');
            return redirect()->intended($redirectTo);
        }

        return view('frontend.page.authentication.login');
    }

    public function userLogin(Request $request)
    {

        //  dd('LoginController@login called');
        Log::info('userLogin called', ['email' => $request->input('email'), 'ip' => $request->ip()]);

        // Validate incoming data
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);
        Log::info('Login validation passed', ['email' => $request->input('email')]);

        // Build a throttling key per email+ip to avoid user enumeration attacks
        $throttleKey = $this->throttleKey($request->input('email'), $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, $this->maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = (int) ceil($seconds / 60);
            $message = "Too many login attempts. Please try again in {$minutes} minute(s).";

            Log::warning('Login throttled', ['email' => $request->input('email'), 'wait_seconds' => $seconds]);

            if ($request->expectsJson() || $request->ajax()) {
                // Don't reveal rate-limit details to AJAX clients — return a generic failure
                return response()->json(['message' => 'Login failed'], 429);
            }

            Toastr::error($message);
            return redirect()->back()->withInput();
        }

        $credentials = $request->only('email', 'password');

        // Use the default guard configured in config/auth.php (auth.defaults.guard).
        // Avoid hardcoding 'web' so the authentication guard used for login matches
        // the guard checked by the 'auth' middleware (prevents mismatched sessions).
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Successful login: clear attempts, regenerate session to prevent fixation
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();


            // ✅ Check if user email is verified
            $user = Auth::user();
            if (is_null($user->email_verified_at)) {
                Auth::logout();
                Toastr::error('Your account is inactive. Please verify your email before login.');
                return redirect()->back()->withInput();
            }


            // Store user session data based on role

            Session::put('user_email', $request->input('email'));
            // Session::put('user_role', $roleName);

            // Determine redirect based on the authenticated user's role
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
                $roleName = $roleMap[$user->role_id] ?? 'customer';
            }

            // Map roles to routes
            switch ($roleName) {
                case 'admin':
                    $redirectTo = route('admin.dashboard');
                    break;
                case 'customer':
                    $redirectTo = route('customer.dashboard');
                    break;
                case 'vendor':
                    $redirectTo = route('vendor.dashboard');
                    break;
                case 'instructor':
                    $redirectTo = route('instructor.dashboard');
                    break;
                default:
                    $redirectTo = route('customer.dashboard');
                    break;
            }

            Log::info('Login successful', [
                'email'    => $request->input('email'),
                'user_id'  => $user->id ?? null,
                'role'     => $roleName,
                'redirect' => $redirectTo,
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                // Return JSON with a redirect URL for the frontend to follow
                return response()->json([
                    'message'  => 'Login successful',
                    'redirect' => $redirectTo,
                ], 200);
            }

            Toastr::success('Login successful');
            return redirect()->intended($redirectTo);
        }

        // Failed attempt: increment rate limiter but do not reveal which part (email/password) failed
        RateLimiter::hit($throttleKey, $this->decayMinutes * 60);

        Log::warning('Login failed: invalid credentials', ['email' => $request->input('email')]);

        $errorMessage = 'Invalid credentials provided.';

        if ($request->expectsJson() || $request->ajax()) {
            // Do NOT reveal whether email or password failed to AJAX clients
            return response()->json([
                'message' => 'Login failed',
            ], 422);
        }

        Toastr::error($errorMessage);
        return redirect()->back()->withInput();
    }

    /**
     * Create a rate limiter key for the login attempt.
     * Use a normalized email to avoid case-sensitivity differences.
     */
    protected function throttleKey($email, $ip)
    {
        return 'login:' . Str::lower($email) . '|' . $ip;
    }
}
