<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Profile;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    public function register()
    {

        return view('frontend.page.authentication.register');
    }




    public function customerRegister()
    {

        return view('frontend.page.authentication.register-customer');
    }

    public function instructorRegister()
    {
        return view('frontend.page.authentication.register-instructor');
    }

    public function vendorRegister()
    {
        return view('frontend.page.authentication.register-vendor');
    }

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255'
        ]);

        $role = Role::where('name', 'customer')->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => 2,
            'password' => Hash::make($request->password),


        ]);

        $user->assignRole($role);



        Profile::create([
            'user_id' => $user->id,
            'first_name' => $user->name,
            'last_name' => '',
            'phone' => $request->phone,
            'address_line_1' => $request->location,


        ]);

        Toastr::success('Customer account created successfully!');
        return redirect()->route('login');
    }

    public function storeInstructor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'expertise' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'experience_years' => 'nullable|integer|min:0'
        ]);


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'bio' => $request->bio,
            'expertise' => $request->expertise,
            'experience_years' => $request->experience_years,
            'role_id' => 3,
        ]);
        
        // Assign Spatie role
        $instructorRole = Role::where('name', 'instructor')->first();
        if ($instructorRole) {
            $user->assignRole($instructorRole);
        }

        Profile::create([
            'user_id' => $user->id,
            'first_name' => $user->name,
            'last_name' => '',
            'phone' => $request->phone,
            'address_line_1' => $request->location,
        ]);

       session()->flush();

        Toastr::success('Instructor account created successfully!');
        return redirect()->route('login');
    }

    public function storeVendor(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'required|string|max:255',
            'company_size' => 'nullable|string|max:50',
            'industry' => 'nullable|string|max:255',
            'website' => 'nullable|url'
        ]);


        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 4,
            'company_name' => $request->company_name,
            'company_size' => $request->company_size,
            'industry' => $request->industry,
            'website' => $request->website
        ]);
        
        // Assign Spatie role
        $vendorRole = Role::where('name', 'vendor')->first();
        if ($vendorRole) {
            $user->assignRole($vendorRole);
        }

        Profile::create([
            'user_id' => $user->id,
            'first_name' => $user->name,
            'last_name' => '',
            'phone' => $request->phone,
            'address_line_1' => $request->location,
        ]);

       session()->flush();

        Toastr::success('Recruiter account created successfully!');
        return redirect()->route('login');
    }

    public function userRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|string|in:admin,customer,vendor,instructor',
        ]);

        $roleName = $request->input('role', 'customer');
        $role = Role::where('name', $roleName)->first();

        if (!$role) {
            $role = Role::where('name', 'customer')->first();
        }

        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            Toastr::error('Email already exists');
            return redirect()->back()->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($role) {
            $user->assignRole($role);
        }

        if ($role && $role->name === 'customer') {
            Customer::create([
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->password,
                'email_verified_at' => now(),
            ]);
        }

        Toastr::success('Your account has been created successfully!');
        return redirect()->route('login');
    }
}
