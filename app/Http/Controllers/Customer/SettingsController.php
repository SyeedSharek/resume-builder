<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;


class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $profile = Profile::where('user_id', $user->id)->firstOrFail();

        $preferences = UserPreference::firstOrCreate(['user_id' => $user->id]);

        $notificationSettings = $preferences->notifications ?? [];
        $privacySettings = $preferences->privacy ?? [];

        return view('frontend.customer.settings.index', compact('user', 'profile', 'preferences', 'notificationSettings', 'privacySettings'));
    }



    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'address_line_1' => 'nullable|string|max:255',

        ]);

        // update user basic info
        $user->update([
            'name' => $request->first_name,
            'email' => $request->email,
            'bio' => $request->bio,
        ]);

        // Ensure profile exists
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

        // Update profile info
        $profile->fill([
            'first_name' => $request->first_name,
            'phone' => $request->phone,
            'address_line_1' => $request->location,


        ])->save();


        if ($request->expectsJson()) {
            return response()->json(['message' => 'Profile updated successfully!']);
        }

        return redirect()->back()->with('success', 'Profile updated successfully!');

    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully!'
        ]);
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'theme' => 'nullable|in:light,dark,auto',
            'language' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:50',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'job_alerts' => 'boolean',
            'course_updates' => 'boolean',
            'resume_tips' => 'boolean',
            'marketing_emails' => 'boolean',
            'profile_visibility' => 'nullable|in:public,private,contacts',
            'resume_visibility' => 'nullable|in:public,private,employers',
            'show_online_status' => 'boolean',
            'allow_messages' => 'boolean'
        ]);

        UserPreference::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->all()
        );

        return response()->json([
            'success' => true,
            'message' => 'Preferences updated successfully!'
        ]);
    }

    public function updateNotificationSettings(Request $request)
    {
        $request->validate([
            'email_notifications' => 'nullable',
            'push_notifications' => 'nullable',
            'sms_notifications' => 'nullable',
            'job_alerts' => 'nullable',
            'course_updates' => 'nullable',
            'resume_feedback' => 'nullable',
            'interview_reminders' => 'nullable',
            'assignment_deadlines' => 'nullable',
            'marketing_emails' => 'nullable',
            'weekly_digest' => 'nullable'
        ]);

        $preferences = UserPreference::firstOrCreate(['user_id' => Auth::id()]);

        $notificationKeys = [
            'email_notifications', 'push_notifications', 'sms_notifications', 'job_alerts',
            'course_updates', 'resume_feedback', 'interview_reminders', 'assignment_deadlines',
            'marketing_emails', 'weekly_digest'
        ];

        $settings = [];
        foreach ($notificationKeys as $key) {
            // An unchecked checkbox will not be in the request, so treat it as false.
            $settings[$key] = $request->has($key);
        }

        // Use the correct column name 'notifications' and pass the array directly.
        // The 'array' cast on the UserPreference model will handle JSON encoding.
        $preferences->update(['notifications' => $settings]);

        return response()->json([
            'success' => true,
            'message' => 'Notification settings updated successfully!'
        ]);
    }

    public function updatePrivacySettings(Request $request)
    {
        $validatedData = $request->validate([
            'profile_visibility' => 'required|in:public,private,contacts',
            'resume_visibility' => 'required|in:public,private,employers',
            'show_online_status' => 'nullable',
            'allow_messages' => 'nullable',
        ]);

        $preferences = UserPreference::firstOrCreate(['user_id' => Auth::id()]);

        // Handle checkboxes, as unchecked boxes are not present in the request
        $validatedData['show_online_status'] = $request->has('show_online_status');
        $validatedData['allow_messages'] = $request->has('allow_messages');

        // Use the correct column name 'privacy' and let the model handle JSON casting
        $preferences->update(['privacy' => $validatedData]);

        return response()->json([
            'success' => true,
            'message' => 'Privacy settings updated successfully!'
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'confirmation' => 'required|in:DELETE'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password is incorrect.'
            ], 422);
        }

        // Soft delete or anonymize user data
        $user->update([
            'email' => 'deleted_' . $user->id . '@deleted.com',
            'name' => 'Deleted User',
            'status' => 'deleted',
            'deleted_at' => now()
        ]);

        // Delete profile data
        if ($user->profile) {
            if ($user->profile->avatar) {
                Storage::disk('public')->delete($user->profile->avatar);
            }
            $user->profile->delete();
        }

        // Logout user
        Auth::logout();

        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully.',
            'redirect' => route('login')
        ]);
    }

    public function exportData()
    {
        $user = Auth::user();

        $data = [
            'user' => $user->toArray(),
            'profile' => $user->profile ? $user->profile->toArray() : null,
            'resumes' => $user->resumes()->with([
                'resumeEducations',
                'resumeExperiences',
                'resumeSkills',
                'resumeProjects',
                'resumeCertifications',
                'resumeLanguages'
            ])->get()->toArray(),
            'job_applications' => $user->jobApplications()->with('job')->get()->toArray(),
            'enrollments' => $user->enrollments()->with('course')->get()->toArray(),
            'certificates' => $user->certificates()->with('course')->get()->toArray(),
            'preferences' => $user->preferences ? $user->preferences->toArray() : null
        ];

        $filename = 'user_data_export_' . date('Y-m-d_H-i-s') . '.json';

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }

    public function twoFactorAuth()
    {
        // Placeholder for 2FA implementation
        return view('frontend.customer.settings.two-factor');
    }

    public function enableTwoFactor(Request $request)
    {
        // Placeholder for 2FA enable implementation
        return response()->json([
            'success' => true,
            'message' => 'Two-factor authentication will be implemented in a future update.'
        ]);
    }

    public function disableTwoFactor(Request $request)
    {
        // Placeholder for 2FA disable implementation
        return response()->json([
            'success' => true,
            'message' => 'Two-factor authentication disabled.'
        ]);
    }

    public function connectedAccounts()
    {
        $user = Auth::user();
        $socialAccounts = $user->socialAccounts;

        return view('frontend.customer.settings.connected-accounts', compact('socialAccounts'));
    }

    public function disconnectAccount($provider)
    {
        $user = Auth::user();
        $socialAccount = $user->socialAccounts()->where('provider', $provider)->first();

        if ($socialAccount) {
            $socialAccount->delete();
            return response()->json([
                'success' => true,
                'message' => ucfirst($provider) . ' account disconnected successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Account not found.'
        ], 404);
    }
}
