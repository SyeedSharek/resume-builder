<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Resume;
use App\Models\JobListing;
use App\Models\Course;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');
        $results = [];

        if ($query) {
            $results = [
                'users' => User::where('name', 'like', "%{$query}%")
                              ->orWhere('email', 'like', "%{$query}%")
                              ->take(5)->get(),
                'resumes' => Resume::where('title', 'like', "%{$query}%")
                                  ->with('user')
                                  ->take(5)->get(),
                'jobs' => JobListing::where('title', 'like', "%{$query}%")
                                   ->orWhere('description', 'like', "%{$query}%")
                                   ->take(5)->get(),
                'courses' => Course::where('title', 'like', "%{$query}%")
                                  ->orWhere('description', 'like', "%{$query}%")
                                  ->take(5)->get(),
            ];
        }

        return view('backend.admin.search.index', compact('query', 'results'));
    }
}