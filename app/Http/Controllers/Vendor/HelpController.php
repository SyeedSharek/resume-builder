<?php
namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\HelpArticle;

class HelpController extends Controller
{
    public function index()
    {
        $faqs = HelpArticle::active()->byType('faq')->orderBy('order')->get()
            ->map(function ($faq) {
                return ['question' => $faq->title, 'answer' => $faq->content];
            });

        $tutorials = HelpArticle::active()->byType('tutorial')->orderBy('order')->get()
            ->map(function ($tutorial) {
                return [
                    'title'    => $tutorial->title,
                    'duration' => $tutorial->metadata['duration'] ?? '5 min',
                    'url'      => $tutorial->metadata['url'] ?? '#',
                ];
            });

        $contactInfo = HelpArticle::active()->byType('contact')->orderBy('order')->get()
            ->keyBy('category')
            ->map(function ($contact) {
                return $contact->content;
            });

        $helpData = [
            'faqs'      => $faqs,
            'tutorials' => $tutorials,
            'contact'   => [
                'email' => $contactInfo['email'] ?? 'support@talenthub.com',
                'phone' => $contactInfo['phone'] ?? '+8801340424625',
                'hours' => $contactInfo['hours'] ?? '9 AM - 6 PM EST',
            ],
        ];

        return view('backend.vendor.help.index', compact('helpData'));
    }
}
