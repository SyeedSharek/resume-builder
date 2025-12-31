<?php

namespace App\Http\Controllers;

use App\Services\MockAIService;
use Illuminate\Http\Request;

class AIContentController extends Controller
{
    private $aiService;

    public function __construct(MockAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function generateContent(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
            'type' => 'required|string|in:experience,education,project,skill,certification,award,volunteering,publication,reference,hobby,language'
        ]);

        $result = $this->aiService->generateContent(
            $request->prompt,
            $request->type
        );

        return response()->json($result);
    }
}