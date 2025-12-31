<?php
namespace App\Http\Controllers;

class ResumePreviewController extends Controller
{
    public function resumePreview($Rid, $Sid)
    {
        $path = public_path("assets/data/{$Rid}.json");

        if (! file_exists($path)) {
            abort(404, 'Resume not found');
        }

        $resumeData = file_get_contents($path);
        return view("resume.{$Sid}", compact('resumeData'));
    }
}
