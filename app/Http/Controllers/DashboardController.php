<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function redirectToDashboard()
    {
        $user = Auth::user();
        $roleName = $user->getRoleName();

        switch ($roleName) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'customer':
                return redirect()->route('customer.dashboard');
            case 'vendor':
                return redirect()->route('vendor.dashboard');
            case 'instructor':
                return redirect()->route('instructor.dashboard');
            default:
                return redirect()->route('customer.onboarding1');
        }
    }
}