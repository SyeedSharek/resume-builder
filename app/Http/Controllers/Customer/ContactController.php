<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.page.contact-us');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($request->only(['name', 'email', 'subject', 'message']));

        return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }

    public function dashboardContact()
    {
        $profile = Profile::where('user_id', Auth::id())->first();
        return view('frontend.page.dashboard.dashboard-contact', compact('profile'));
    }


    public function updateProfile(Request $request)
    {
        // Ensure request comes from an authenticated user (AJAX requests may omit cookies/credentials)
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized. Please log in and try again.'], 401);
        }
 
        $userId = Auth::id();

        $rules = [
            'first_name'       => 'required|string|max:255',
            'last_name'        => 'required|string|max:255',
            'phone'            => 'nullable|string|max:50',
            'alternate_phone'  => 'nullable|string|max:50',
            'address_line_1'   => 'required|string|max:255',
            'address_line_2'   => 'nullable|string|max:255',
            'city'             => 'required|string|max:120',
            'state'            => 'nullable|string|max:120',
            'country'          => 'required|string|max:120',
            'postal_code'      => 'required|string|max:50',
            'linkedin_url'     => 'nullable|url|max:255',
            'github_url'       => 'nullable|url|max:255',
            'website_url'      => 'nullable|url|max:255',
            'profile_photo'    => 'nullable|string|max:255',
            'cover_photo'      => 'nullable|string|max:255',
        ];

        $validated = $request->validate($rules);

        try {
            // Use only validated fields + user_id to avoid accidental mass-assignment
            $data = array_merge($validated, ['user_id' => $userId]);

            $profile = Profile::updateOrCreate(
                ['user_id' => $userId],
                $data
            );

            return response()->json([
                'message' => 'Profile updated successfully.',
                'profile' => $profile,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Profile update failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Failed to update profile. Please try again later.'
            ], 500);
        }
    }
}
