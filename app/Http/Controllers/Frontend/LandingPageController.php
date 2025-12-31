<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    public function index()
    {
        // Get dynamic content from database
        $landingPageContent = $this->getLandingPageContent();
        $testimonials = $this->getFeaturedTestimonials();
        $stats = $this->getStats();

        return view('frontend.page.landing_page.index', [
            'landingPageContent' => $landingPageContent,
            'testimonials' => $testimonials,
            'stats' => $stats,
            'latestTemplates' => $this->getLatestTemplates(),
            'latestCourses' => $this->getLatestCourses(),
            'latestJobs' => $this->getLatestJobs(),
            'topRecruiters' => $this->getTopRecruiters()
        ]);
    }

    private function getLandingPageContent()
    {
        $contents = DB::table('landing_page_contents')->get();
        $organized = [];

        foreach ($contents as $content) {
            $organized[$content->section][$content->key] = $content->value;
        }

        return $organized;
    }

    private function getFeaturedTestimonials()
    {
        return DB::table('testimonials')
            ->where('is_featured', true)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
    }

    private function getStats()
    {
        return [
            'active_users' => DB::table('users')->where('status', 'active')->count(),
            'resumes_created' => DB::table('resumes')->count(),
            'jobs_posted' => DB::table('job_listings')->where('status', 'active')->count(),
            'courses_available' => DB::table('courses')->where('status', 'published')->count(),
        ];
    }

    private function getLatestTemplates()
    {
        return DB::table('resume_templates')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
    }

    private function getLatestCourses()
    {
        return DB::table('courses')
            ->join('users', 'courses.instructor_id', '=', 'users.id')
            ->select('courses.*', 'users.name as instructor_name')
            ->where('courses.status', 'approved')
            ->orderBy('courses.created_at', 'desc')
            ->limit(4)
            ->get();
    }

    private function getLatestJobs()
    {
        return DB::table('job_listings')
            ->join('companies', 'job_listings.company_id', '=', 'companies.id')
            ->select('job_listings.*', 'companies.name as company_name', 'companies.logo as company_logo')
            ->where('job_listings.status', 'active')
            ->orderBy('job_listings.created_at', 'desc')
            ->limit(4)
            ->get();
    }

    private function getTopRecruiters()
    {
        return DB::table('companies')
            ->select('companies.*', DB::raw('COUNT(job_listings.id) as job_count'))
            ->leftJoin('job_listings', 'companies.id', '=', 'job_listings.company_id')
            ->where('companies.status', 'active')
            ->groupBy('companies.id')
            ->orderBy('job_count', 'desc')
            ->limit(4)
            ->get();
    }
}
