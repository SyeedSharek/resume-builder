<?php

namespace App\Http\Controllers\Instructor;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::where('user_id', Auth::id())->first();
        $totalCourses = Course::where('instructor_id', Auth::id())->count();

        return view('backend.instructor.profile.index', compact('profile','totalCourses'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.instructor.profile.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('backend.instructor.profile.show', compact('id'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $profile = Profile::where('user_id', Auth::id())->first();

        // Create profile if it doesn't exist
        if (!$profile) {
            $profile = new Profile(['user_id' => Auth::id()]);
        }

        return view('backend.instructor.profile.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $request->validate([
    //         'title' => 'nullable|string|max:255',
    //         'first_name' => 'required|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'address_line_1' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'country' => 'required|string|max:255',
    //         'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     $profile = Profile::where('user_id', Auth::id())->first();

    //     $data = [
    //         'user_id' => Auth::id(),
    //         'title' => $request->input('title'),
    //         'first_name' => $request->input('first_name'),
    //         'last_name' => $request->input('last_name'),
    //         'address_line_1' => $request->input('address_line_1'),
    //         'city' => $request->input('city'),
    //         'country' => $request->input('country'),
    //     ];

    //     // Handle profile photo upload
    //     if ($request->hasFile('profile_photo')) {
    //         // Delete old photo if exists
    //         if ($profile && $profile->profile_photo && \Storage::disk('public')->exists($profile->profile_photo)) {
    //             \Storage::disk('public')->delete($profile->profile_photo);
    //         }

    //         $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
    //     }

    //     if ($profile) {
    //         $profile->update($data);
    //     } else {
    //         Profile::create($data);
    //     }

    //     return redirect()->route('instructor.profile.index')->with('success', 'Profile updated successfully!');
    // }
    public function update(Request $request, string $id)
{
    $request->validate([
        'title' => 'nullable|string|max:255',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'address_line_1' => 'required|string|max:255',
        'city' => 'required|string|max:255',
        'country' => 'required|string|max:255',
        'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $profile = Profile::where('user_id', Auth::id())->first();

    $data = [
        'user_id' => Auth::id(),
        'title' => $request->input('title'),
        'first_name' => $request->input('first_name'),
        'last_name' => $request->input('last_name'),
        'address_line_1' => $request->input('address_line_1'),
        'city' => $request->input('city'),
        'country' => $request->input('country'),
    ];

    // Handle profile photo upload
    if ($request->hasFile('profile_photo')) {
        $file = $request->file('profile_photo');

        // Delete old photo if exists
        if ($profile && $profile->profile_photo && file_exists(public_path($profile->profile_photo))) {
            unlink(public_path($profile->profile_photo));
        }

        // Generate unique filename
        $filename = time() . '_' . $file->getClientOriginalName();

        // Move file to public/img/profile
        $file->move(public_path('img/profile'), $filename);

        // Save relative path to database
        $data['profile_photo'] = 'img/profile/' . $filename;
    }

    if ($profile) {
        $profile->update($data);
    } else {
        Profile::create($data);
    }

    return redirect()->route('instructor.profile.index')->with('success', 'Profile updated successfully!');
}


    /**
     * Display public view of instructor profile.
     */
    public function publicView($userId)
    {
        $user = \App\Models\User::findOrFail($userId);
        $profile = Profile::where('user_id', $userId)->first();

        return view('backend.instructor.profile.public', compact('user', 'profile'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
