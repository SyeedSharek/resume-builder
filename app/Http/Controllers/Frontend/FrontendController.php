<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Testimonial;
use App\Http\Controllers\Controller;

class FrontendController extends Controller
{
    public function index()
    {
        $landingPageContent = \App\Models\LandingPageContent::where('is_active', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section')
            ->map(function ($items) {
                return $items->pluck('value', 'key');
            });
            
        return view('frontend.page.landing_page.index', compact('landingPageContent'));
    }

    public function template()
    {
        $templates = \App\Models\ResumeTemplate::all();
        $categories = \App\Models\Category::all();
        
        $templatesPageContent = \App\Models\TemplatesPageContent::where('is_active', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section')
            ->map(function ($items) {
                return $items->pluck('value', 'key');
            });

        return view('frontend.page.all-templates', compact('templates', 'categories', 'templatesPageContent'));
    }

    public function about()
    {
        $saasTestimonials = Testimonial::ofType('saas')
            ->where('is_approved', true)
            ->where('is_featured', true)
            ->limit(3)
            ->get();
            
        $aboutContent = \App\Models\AboutContent::where('is_active', true)
            ->orderBy('section')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section')
            ->map(function ($items) {
                return $items->pluck('value', 'key');
            });
            
        return view('frontend.page.about-us', compact('saasTestimonials', 'aboutContent'));
    }

    public function price()
    {
        return view('frontend.page.subcription.pricing');
    }

    public function contact()
    {
        return view('frontend.page.contact-us');
    }

    public function pricingYearly()
    {
        return view('frontend.page.subcription.pricing-yearly');
    }

    public function showPage($slug)
    {
        $page = \App\Models\Page::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
        return view('frontend.page.dynamic-page', compact('page'));
    }
}
