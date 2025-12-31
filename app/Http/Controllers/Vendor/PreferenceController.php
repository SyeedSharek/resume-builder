<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\UserPreference;
use Illuminate\Http\Request;

class PreferenceController extends Controller
{
    public function index()
    {
        $userPreference = UserPreference::where('user_id', auth()->id())->first();
        
        $preferences = [
            'notifications' => $userPreference->notifications ?? [
                'email_applications' => true,
                'email_interviews' => true,
                'sms_reminders' => false,
                'desktop_notifications' => true
            ],
            'display' => $userPreference->display ?? [
                'theme' => 'light',
                'language' => 'en',
                'timezone' => 'UTC',
                'date_format' => 'Y-m-d'
            ],
            'privacy' => $userPreference->privacy ?? [
                'profile_visibility' => 'public',
                'show_online_status' => true,
                'allow_messages' => true
            ]
        ];

        return view('backend.vendor.preferences.index', compact('preferences'));
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'notifications' => 'array',
                'display' => 'array',
                'display.theme' => 'in:light,dark',
                'display.language' => 'string|max:5'
            ]);
            
            // Convert JavaScript booleans to PHP booleans
            $notifications = [];
            if ($request->has('notifications')) {
                foreach ($request->notifications as $key => $value) {
                    $notifications[$key] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                }
            }

            UserPreference::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'notifications' => $notifications,
                    'display' => $request->display ?? [],
                    'privacy' => $request->privacy ?? []
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Preferences updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update preferences: ' . $e->getMessage()
            ], 500);
        }
    }
}