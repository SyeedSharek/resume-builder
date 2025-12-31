<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends BaseApiController
{
    public function show()
    {
        $user = auth()->user()->load(['profile', 'subscription', 'resumes', 'applications']);
        return $this->resource(new UserResource($user), 'Profile retrieved successfully');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'website' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'skills' => 'array',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'current_position' => 'nullable|string|max:255',
            'current_company' => 'nullable|string|max:255',
            'education_level' => 'nullable|in:high_school,bachelor,master,phd,other',
            'preferred_job_type' => 'nullable|in:full-time,part-time,contract,freelance',
            'expected_salary_min' => 'nullable|numeric|min:0',
            'expected_salary_max' => 'nullable|numeric|min:0|gte:expected_salary_min',
            'salary_currency' => 'nullable|string|size:3',
            'availability' => 'nullable|in:immediate,2_weeks,1_month,3_months',
            'remote_work' => 'boolean',
            'willing_to_relocate' => 'boolean'
        ]);

        // Update user basic info
        $userFields = ['name', 'email'];
        $user->update(array_intersect_key($validated, array_flip($userFields)));

        // Update or create profile
        $profileFields = array_diff_key($validated, array_flip($userFields));
        if (!empty($profileFields)) {
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                $profileFields
            );
        }

        return $this->resource(new UserResource($user->load('profile')), 'Profile updated successfully');
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user = auth()->user();
        
        // Delete old avatar
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $avatarPath]);

        return $this->success([
            'avatar_url' => asset('storage/' . $avatarPath)
        ], 'Avatar uploaded successfully');
    }

    public function deleteAvatar()
    {
        $user = auth()->user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
        }

        return $this->success(null, 'Avatar deleted successfully');
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = auth()->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return $this->validationError(['current_password' => 'Current password is incorrect']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return $this->success(null, 'Password changed successfully');
    }

    public function deleteAccount(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required',
            'confirmation' => 'required|in:DELETE'
        ]);

        $user = auth()->user();

        if (!Hash::check($validated['password'], $user->password)) {
            return $this->validationError(['password' => 'Password is incorrect']);
        }

        // Delete user data
        $user->resumes()->delete();
        $user->applications()->delete();
        $user->enrollments()->delete();
        
        // Delete avatar
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return $this->success(null, 'Account deleted successfully');
    }
}