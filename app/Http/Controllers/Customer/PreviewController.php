<?php
namespace App\Http\Controllers\Customer;

use App\Models\Skill;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Certificate;
use App\Http\Controllers\Controller;
use App\Models\Summary;
use Illuminate\Support\Facades\Auth;

class PreviewController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // শুধু একটি profile নেওয়া
        $profile = Profile::with('user')->where('user_id', $user->id)->first();

        // ওই ইউজারের experience
        $experiences = Experience::where('user_id', $user->id)->get()->map(function ($exp) {
            $exp->start_formatted = $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('F Y') : '';
            $exp->end_formatted = $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('F Y') : 'Present';
            return $exp;
        });

        $educations = Education::where('user_id', $user->id)->get()->map(function ($edu) {
            $edu->start_formatted = $edu->start_date ? \Carbon\Carbon::parse($edu->start_date)->format('F Y') : '';
            $edu->end_formatted = $edu->end_date ? \Carbon\Carbon::parse($edu->end_date)->format('F Y') : 'Present';
            return $edu;
        });

        $skills = Skill::with('category')->where('user_id', $user->id)->get();

        $projects = Project::where('user_id', $user->id)->get()->map(function ($project) {
            $project->start_formatted = $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('F Y') : '';
            $project->end_formatted = $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('F Y') : 'Present';
            return $project;
        });

         $certifications = Certificate::where('user_id', $user->id)->get()->map(function ($certificate) {
            $certificate->start_formatted = $certificate->issue_date ? \Carbon\Carbon::parse($certificate->issue_date)->format('F Y') : '';
            $certificate->end_formatted = $certificate->expiration_date ? \Carbon\Carbon::parse($certificate->expiration_date)->format('F Y') : 'Not Expired';
            return $certificate;
        });

        $summary = Summary::where('user_id',$user->id)->first();


        return view('frontend.customer.dashboard.finish.list', compact('experiences', 'profile', 'educations', 'skills','projects','certifications','summary'));
    }
}
