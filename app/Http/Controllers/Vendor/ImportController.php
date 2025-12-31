<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    public function candidates(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx|max:2048'
        ]);

        $file = $request->file('file');
        
        // Mock processing
        $processed = [
            'total' => 50,
            'imported' => 45,
            'skipped' => 5,
            'errors' => []
        ];

        return response()->json([
            'success' => true,
            'message' => 'Candidates imported successfully',
            'data' => $processed
        ]);
    }

    public function jobs(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx|max:2048'
        ]);

        $file = $request->file('file');
        
        // Mock processing
        $processed = [
            'total' => 25,
            'imported' => 23,
            'skipped' => 2,
            'errors' => []
        ];

        return response()->json([
            'success' => true,
            'message' => 'Jobs imported successfully',
            'data' => $processed
        ]);
    }

    public function downloadTemplate($type)
    {
        $templates = [
            'candidates' => [
                'filename' => 'candidates_template.csv',
                'headers' => ['Name', 'Email', 'Phone', 'Skills', 'Experience', 'Location']
            ],
            'jobs' => [
                'filename' => 'jobs_template.csv',
                'headers' => ['Title', 'Description', 'Requirements', 'Location', 'Salary Min', 'Salary Max', 'Employment Type']
            ]
        ];

        if (!isset($templates[$type])) {
            return response()->json(['error' => 'Invalid template type'], 400);
        }

        $template = $templates[$type];
        $csv = implode(',', $template['headers']) . "\n";
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $template['filename'] . '"');
    }
}