<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecurityController extends Controller
{
    public function index()
    {
        $loginHistory = SecurityLog::where('user_id', auth()->id())
            ->where('action', 'login')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function($log) {
                return [
                    'ip' => $log->ip_address,
                    'location' => $log->location ?? 'Unknown',
                    'time' => $log->created_at
                ];
            });

        $securityData = [
            'two_factor_enabled' => false,
            'last_login' => $loginHistory->first()['time'] ?? now(),
            'active_sessions' => 1,
            'login_history' => $loginHistory
        ];

        return view('backend.vendor.security.index', compact('securityData'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed'
        ]);

        // Mock password validation
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 400);
        }

        // Update password
        auth()->user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        // Log security event
        SecurityLog::create([
            'user_id' => auth()->id(),
            'action' => 'password_change',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'location' => 'Unknown'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully'
        ]);
    }
}