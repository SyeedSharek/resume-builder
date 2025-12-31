<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageContent;
use Illuminate\Http\Request;

class LandingPageContentController extends Controller
{
    public function index()
    {
        $contents = LandingPageContent::orderBy('section')->orderBy('sort_order')->get()->groupBy('section');
        return view('backend.admin.landing-page-content.index', compact('contents'));
    }

    public function edit($section)
    {
        $contents = LandingPageContent::where('section', $section)->orderBy('sort_order')->get();
        return view('backend.admin.landing-page-content.edit', compact('contents', 'section'));
    }

    public function update(Request $request, $section)
    {
        $request->validate([
            'contents' => 'required|array',
            'contents.*.value' => 'required|string'
        ]);

        foreach ($request->contents as $id => $data) {
            LandingPageContent::where('id', $id)->update(['value' => $data['value']]);
        }

        return redirect()->route('admin.landing-page-content.index')
            ->with('success', 'Content updated successfully.');
    }
}