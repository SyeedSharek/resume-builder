<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplatesPageContent;
use Illuminate\Http\Request;

class TemplatesPageContentController extends Controller
{
    public function index()
    {
        $contents = TemplatesPageContent::orderBy('section')->orderBy('sort_order')->get()->groupBy('section');
        return view('backend.admin.templates-page-content.index', compact('contents'));
    }

    public function edit($section)
    {
        $contents = TemplatesPageContent::where('section', $section)->orderBy('sort_order')->get();
        return view('backend.admin.templates-page-content.edit', compact('contents', 'section'));
    }

    public function update(Request $request, $section)
    {
        $request->validate([
            'contents' => 'required|array',
            'contents.*.value' => 'required|string'
        ]);

        foreach ($request->contents as $id => $data) {
            TemplatesPageContent::where('id', $id)->update(['value' => $data['value']]);
        }

        return redirect()->route('admin.templates-page-content.index')
            ->with('success', 'Content updated successfully.');
    }
}