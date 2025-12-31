<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Interview;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index()
    {
        return view('backend.vendor.search.index');
    }

    public function globalSearch(Request $request)
    {
        $query = $request->input('query');
        $type = $request->input('type', 'all');
        $companyId = auth()->user()->company_id;

        $results = [];

        if ($type === 'all' || $type === 'candidates') {
            $results['candidates'] = User::where('role', 'customer')
                ->where(function($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%");
                })
                ->limit(5)
                ->get(['id', 'name', 'email']);
        }

        if ($type === 'all' || $type === 'jobs') {
            $results['jobs'] = JobListing::where('company_id', $companyId)
                ->where('title', 'like', "%{$query}%")
                ->limit(5)
                ->get(['id', 'title', 'status']);
        }

        if ($type === 'all' || $type === 'applications') {
            $results['applications'] = JobApplication::whereHas('jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->whereHas('user', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with(['user', 'jobListing'])
            ->limit(5)
            ->get();
        }

        if ($type === 'all' || $type === 'interviews') {
            $results['interviews'] = Interview::whereHas('jobApplication.jobListing', function($q) use ($companyId) {
                $q->where('company_id', $companyId);
            })
            ->whereHas('jobApplication.user', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with(['jobApplication.user', 'jobApplication.jobListing'])
            ->limit(5)
            ->get();
        }

        return response()->json($results);
    }
}