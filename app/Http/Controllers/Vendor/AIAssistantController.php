<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AIAssistantController extends Controller
{
    public function query(Request $request)
    {
        $query = $request->input('query');
        
        // Mock AI responses based on query
        $responses = [
            'candidates' => 'Based on your current job postings, I found 15 potential candidates with matching skills. Would you like me to show you the top 5?',
            'interview' => 'I can help you schedule interviews. Your calendar shows availability on Tuesday and Thursday afternoons. Shall I suggest some time slots?',
            'performance' => 'Your job postings are performing well! The "Senior Developer" position has 40% more applications than average. Consider promoting it for better visibility.',
            'default' => 'I can help you with candidate screening, interview scheduling, job performance analysis, and recruitment insights. What would you like to know?'
        ];

        $response = $responses['default'];
        foreach ($responses as $key => $value) {
            if (stripos($query, $key) !== false) {
                $response = $value;
                break;
            }
        }

        return response()->json([
            'response' => $response,
            'suggestions' => [
                'Show me top candidates for Senior Developer',
                'Schedule interviews for this week',
                'Analyze job posting performance',
                'Generate recruitment report'
            ]
        ]);
    }

    public function suggestions()
    {
        $suggestions = [
            [
                'title' => 'Candidate Screening',
                'description' => 'AI-powered candidate matching and screening',
                'action' => 'screen_candidates'
            ],
            [
                'title' => 'Interview Scheduling',
                'description' => 'Smart scheduling based on availability',
                'action' => 'schedule_interviews'
            ],
            [
                'title' => 'Performance Analysis',
                'description' => 'Job posting and recruitment analytics',
                'action' => 'analyze_performance'
            ],
            [
                'title' => 'Talent Insights',
                'description' => 'Market trends and salary benchmarks',
                'action' => 'talent_insights'
            ]
        ];

        return response()->json($suggestions);
    }
}