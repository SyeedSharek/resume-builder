<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutContent;
use Illuminate\Http\Request;

class AboutContentController extends Controller
{
    public function index()
    {
        $contents = AboutContent::orderBy('section')->orderBy('sort_order')->get()->groupBy('section');
        return view('backend.admin.about-content.index', compact('contents'));
    }

    public function edit($section)
    {
        $contents = AboutContent::where('section', $section)->orderBy('sort_order')->get();
        return view('backend.admin.about-content.edit', compact('contents', 'section'));
    }

    public function update(Request $request, $section)
    {
        $request->validate([
            'contents' => 'required|array',
            'contents.*.value' => 'required|string'
        ]);

        foreach ($request->contents as $id => $data) {
            AboutContent::where('id', $id)->update(['value' => $data['value']]);
        }

        return redirect()->route('admin.about-content.index')
            ->with('success', 'Content updated successfully.');
    }
}