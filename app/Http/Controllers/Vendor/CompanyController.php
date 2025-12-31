<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Profile;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $company = auth()->user()->companies()->first();

        if (!$company) {
            return redirect()->route('vendor.company.create');
        }

        $stats = [
            'jobs' => $company->jobListings()->count(),
            'applications' => $company->jobListings()->withCount('jobApplications')->get()->sum('job_applications_count'),
            'employees' => 0, // TODO: Implement employees relationship
            'active_jobs' => $company->jobListings()->where('status', 'active')->count()
        ];

        return view('backend.vendor.company.index', compact('company', 'stats'));
    }

    public function create()
    {
        return view('backend.vendor.company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:2000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('company-logos', 'public');
        }

        Company::create($data);

        return redirect()->route('vendor.company.index')->with('success', 'Company profile created successfully!');
    }

    public function edit(Company $company)
    {
        return view('backend.vendor.company.edit', compact('company'));
    }



    // public function update(Request $request, Company $company)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'phone' => 'nullable|string|max:20',
    //         'website' => 'nullable|url|max:255',
    //         'address' => 'nullable|string|max:500',
    //         'city' => 'nullable|string|max:100',
    //         'state' => 'nullable|string|max:100',
    //         'country' => 'nullable|string|max:100',
    //         'postal_code' => 'nullable|string|max:20',
    //         'industry' => 'nullable|string|max:100',
    //         'company_size' => 'nullable|string|max:50',
    //         'description' => 'nullable|string|max:2000',
    //         'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    //         'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    //     ]);

    //     $data = $request->only([
    //         'name',
    //         'email',
    //         'phone',
    //         'website',
    //         'address',
    //         'city',
    //         'state',
    //         'country',
    //         'postal_code',
    //         'industry',
    //         'company_size',
    //         'description'
    //     ]);

    //     // ✅ Company Logo Save
    //     if ($request->hasFile('logo')) {
    //         $data['logo'] = $request->file('logo')->store('company-logos', 'public');
    //     }

    //     if ($request->hasFile('profile_photo')) {
    //         $uploadPath = public_path('img/profile');
    //         if (!file_exists($uploadPath)) {
    //             mkdir($uploadPath, 0755, true);
    //         }

    //         $file = $request->file('profile_photo');
    //         $filename = time() . '_' . $file->getClientOriginalName();
    //         $file->move($uploadPath, $filename);
    //         $profilePhotoPath = 'img/profile/' . $filename;

    //         $profile = Profile::firstOrCreate(['user_id' => auth()->id()]);

    //         if ($profile->profile_photo && file_exists(public_path($profile->profile_photo))) {
    //             unlink(public_path($profile->profile_photo));
    //         }

    //         $profile->update(['profile_photo' => $profilePhotoPath]);
    //     }

    //     $company->update($data);

    //     return redirect()->route('vendor.company.index')->with('success', 'Company profile updated successfully!');
    // }

    public function update(Request $request, Company $company)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'website' => 'nullable|url|max:255',
        'address' => 'nullable|string|max:500',
        'city' => 'nullable|string|max:100',
        'state' => 'nullable|string|max:100',
        'country' => 'nullable|string|max:100',
        'postal_code' => 'nullable|string|max:20',
        'industry' => 'nullable|string|max:100',
        'company_size' => 'nullable|string|max:50',
        'description' => 'nullable|string|max:2000',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Company Data
    $data = $request->only([
        'name', 'email', 'phone', 'website', 'address',
        'city', 'state', 'country', 'postal_code',
        'industry', 'company_size', 'description'
    ]);

    // Company Logo Save
    if ($request->hasFile('logo')) {
        $data['logo'] = $request->file('logo')->store('company-logos', 'public');
    }

    // Update Company
    $company->update($data);

    // ✅ Profile Image Save
    if ($request->hasFile('profile_image')) {

        $file = $request->file('profile_image');
        $uploadPath = public_path('img/profile');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($uploadPath, $filename);

        $profilePhotoPath = 'img/profile/' . $filename;

        // Get or create profile for the company owner
        $profile = Profile::firstOrCreate(
            ['user_id' => $company->user_id] // 👈 important
        );

        // Delete old photo if exists
        if ($profile->profile_photo && file_exists(public_path($profile->profile_photo))) {
            unlink(public_path($profile->profile_photo));
        }

        // Update profile_photo column
        $profile->update([
            'profile_photo' => $profilePhotoPath
        ]);
    }

    return redirect()->route('vendor.company.index')
                     ->with('success', 'Company profile updated successfully!');
}


}
