<?php

namespace App\Http\Controllers\Customer;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();


        $profile = Profile::where('user_id', $user->id)->firstOrFail();

        // Get user statistics
        $stats = [
            'resumes' => $user->resumes()->count(),
            'applications' => $user->jobApplications()->count(),
            'enrollments' => $user->enrollments()->count(),
            'certificates' => $user->certificates()->count(),
        ];

        return view('frontend.customer.profile.index', compact('user', 'stats', 'profile'));
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'address_line_1' => 'nullable|string|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // update user basic info
        $user->update([
            'name' => $request->first_name,
            'email' => $request->email,
            'bio' => $request->bio,
        ]);

        // Ensure profile exists
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($profile->avatar && Storage::exists('public/' . $profile->avatar)) {
                Storage::delete('public/' . $profile->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $profile->avatar = $avatarPath;
        }

        // Update profile info
        $profile->fill([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'address_line_1' => $request->location,
            'website' => $request->website,
            'linkedin' => $request->linkedin,
            'github' => $request->github,
        ])->save();

        // Update password if provided
        if ($request->filled('password')) {

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            if (Hash::check($request->password, $user->password)) {
                return back()->withErrors(['password' => 'New password cannot be the same as the current password.']);
            }

            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Profile updated successfully!']);
        }

        return redirect()->route('customer.profile.index')->with('success', 'Profile updated successfully!');
    }




    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();


        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);


        $folder = public_path('img/profile');
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        if ($profile->profile_photo && file_exists(public_path($profile->profile_photo))) {
            unlink(public_path($profile->profile_photo));
        }

        $file = $request->file('profile_photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($folder, $filename);


        $profile->profile_photo = 'img/profile/' . $filename;
        $profile->save();

        return response()->json([
            'message' => 'Avatar updated successfully!',
            'avatar_url' => asset($profile->profile_photo)
        ]);
    }




    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
            Storage::delete('public/' . $user->avatar);
        }

        $user->update(['avatar' => null]);

        return response()->json(['message' => 'Avatar deleted successfully!']);
    }

    public function export()
    {
        $user = Auth::user();

        $data = [
            'personal_info' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'bio' => $user->bio,
                'location' => $user->location,
                'website' => $user->website,
                'linkedin' => $user->linkedin,
                'github' => $user->github,
            ],
            'statistics' => [
                'resumes' => $user->resumes()->count(),
                'applications' => $user->jobApplications()->count(),
                'enrollments' => $user->enrollments()->count(),
                'certificates' => $user->certificates()->count(),
            ],
            'export_date' => now()->toISOString()
        ];

        return response()->json([
            'data' => $data,
            'filename' => 'profile_data_' . date('Y-m-d') . '.json'
        ]);
    }
}
