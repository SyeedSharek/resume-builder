<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function dashboard()
    {
        return view('frontend.customer.dashboard.index');
    }
    public function dashboardList()
    {
        return view('frontend.customer.dashboard.dashboard-list');
    }

    public function onboarding1()
    {
        return view('frontend.customer.onboard.onboarding1');
    }
    public function onboarding2()
    {
        return view('frontend.customer.onboard.onboarding2');
    }

    public function onboarding3()
    {
        return view('frontend.customer.onboard.onboarding3');
    }

    public function onboarding4()
    {
        return view('frontend.customer.onboard.onboarding4');
    }

    public function importFile()
    {
        return view('frontend.customer.onboard.import_file');
    }

    public function linkdinFile()
    {
        return view('frontend.customer.onboard.linkdin_file');
    }

    public function logout()
    {

        auth()->logout();
        return redirect()->route('login');
    }

}
