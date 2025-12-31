<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\AISuggestion;
use App\Models\AIAnalysis;
use App\Models\ATSScanResult;
use App\Models\SkillRecommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AIAssistantController extends Controller
{
    public function generateSummary(Request $request)
    {
        $request->validate([
            'job_title' => 'required|string|max:255',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'industry' => 'nullable|string|max:255',
            'key_skills' => 'nullable|string'
        ]);

        try {
            $prompt = $this->buildSummaryPrompt($request->all());
            $summary = $this->callAIService($prompt);

            AISuggestion::create([
                'user_id' => Auth::id(),
                'type' => 'summary',
                'content' => $summary,
                'metadata' => json_encode($request->all())
            ]);

            return response()->json([
                'success' => true,
                'summary' => $summary
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate summary. Please try again.'
            ], 500);
        }
    }

    public function optimizeExperience(Request $request)
    {
        $request->validate([
            'job_title' => 'required|string',
            'company' => 'required|string',
            'description' => 'required|string',
            'target_role' => 'nullable|string'
        ]);

        try {
            $prompt = $this->buildExperiencePrompt($request->all());
            $optimizedDescription = $this->callAIService($prompt);

            AISuggestion::create([
                'user_id' => Auth::id(),
                'type' => 'experience',
                'content' => $optimizedDescription,
                'metadata' => json_encode($request->all())
            ]);

            return response()->json([
                'success' => true,
                'description' => $optimizedDescription
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to optimize experience. Please try again.'
            ], 500);
        }
    }

    public function scanATS(Request $request)
    {
        $request->validate([
            'resume_id' => 'required|exists:resumes,id',
            'job_description' => 'required|string'
        ]);

        $resume = Resume::where('user_id', Auth::id())->findOrFail($request->resume_id);

        try {
            $resumeText = $this->extractResumeText($resume);
            $analysis = $this->performATSAnalysis($resumeText, $request->job_description);

            $scanResult = ATSScanResult::create([
                'user_id' => Auth::id(),
                'resume_id' => $resume->id,
                'job_description' => $request->job_description,
                'score' => $analysis['score'],
                'feedback' => json_encode($analysis['feedback']),
                'suggestions' => json_encode($analysis['suggestions']),
                'missing_keywords' => json_encode($analysis['missing_keywords'])
            ]);

            return response()->json([
                'success' => true,
                'scan_result' => $scanResult
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to scan resume. Please try again.'
            ], 500);
        }
    }

    public function recommendSkills(Request $request)
    {
        $request->validate([
            'job_title' => 'required|string',
            'industry' => 'nullable|string',
            'experience_level' => 'required|in:entry,mid,senior,executive'
        ]);

        try {
            $skills = $this->getSkillRecommendations($request->all());

            foreach ($skills as $skill) {
                SkillRecommendation::updateOrCreate([
                    'user_id' => Auth::id(),
                    'skill_name' => $skill['name']
                ], [
                    'category' => $skill['category'],
                    'importance' => $skill['importance'],
                    'reason' => $skill['reason']
                ]);
            }

            return response()->json([
                'success' => true,
                'skills' => $skills
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get skill recommendations. Please try again.'
            ], 500);
        }
    }

    public function generateCoverLetter(Request $request)
    {
        try {
            $request->validate([
                'content_type' => 'required|in:full_letter,opening,body,closing',
                'tone' => 'required|in:professional,enthusiastic,direct',
                'job_title' => 'required|string',
                'company_name' => 'required|string',
                'applicant_name' => 'required|string'
            ]);

            $aiService = new \App\Services\MockAIService();
            $result = $aiService->generateCoverLetterContent($request->all());

            // Optionally save to database (non-blocking)
            if ($result['success']) {
                try {
                    AISuggestion::create([
                        'user_id' => Auth::id(),
                        'type' => 'cover_letter',
                        'content' => $result['data']['content'],
                        'metadata' => json_encode($request->all())
                    ]);
                } catch (\Exception $e) {
                    // Log but don't fail the request if suggestion saving fails
                    \Log::warning('Failed to save AI suggestion: ' . $e->getMessage());
                }
            }

            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Cover letter generation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate cover letter content. Please try again.'
            ], 500);
        }
    }

    public function analyzeResume(Request $request)
    {
        $request->validate([
            'resume_id' => 'required|exists:resumes,id'
        ]);

        $resume = Resume::where('user_id', Auth::id())->findOrFail($request->resume_id);

        try {
            $resumeText = $this->extractResumeText($resume);
            $analysis = $this->performResumeAnalysis($resumeText);

            AIAnalysis::create([
                'user_id' => Auth::id(),
                'resume_id' => $resume->id,
                'analysis_type' => 'comprehensive',
                'score' => $analysis['overall_score'],
                'feedback' => json_encode($analysis['feedback']),
                'suggestions' => json_encode($analysis['suggestions'])
            ]);

            return response()->json([
                'success' => true,
                'analysis' => $analysis
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to analyze resume. Please try again.'
            ], 500);
        }
    }

    private function buildSummaryPrompt($data)
    {
        return "Generate a professional resume summary for a {$data['experience_level']} level {$data['job_title']} " .
               ($data['industry'] ? "in the {$data['industry']} industry " : "") .
               "with skills in: {$data['key_skills']}. " .
               "Make it compelling, concise (2-3 sentences), and ATS-friendly.";
    }

    private function buildExperiencePrompt($data)
    {
        return "Optimize this job experience description for ATS and impact:\n\n" .
               "Job Title: {$data['job_title']}\n" .
               "Company: {$data['company']}\n" .
               "Current Description: {$data['description']}\n" .
               ($data['target_role'] ? "Target Role: {$data['target_role']}\n" : "") .
               "\nRewrite with strong action verbs, quantifiable achievements, and relevant keywords.";
    }

    private function buildCoverLetterPrompt($data, $resumeText)
    {
        return "Generate a professional cover letter for:\n\n" .
               "Job Title: {$data['job_title']}\n" .
               "Company: {$data['company_name']}\n" .
               "Job Description: {$data['job_description']}\n\n" .
               "Based on this resume summary: " . substr($resumeText, 0, 500) . "\n\n" .
               "Make it personalized, compelling, and highlight relevant experience.";
    }

    private function callAIService($prompt)
    {
        // Mock AI response for now - replace with actual AI service call
        $responses = [
            'summary' => "Results-driven software engineer with 5+ years of experience developing scalable web applications. Proven track record of leading cross-functional teams and delivering high-quality solutions that improve user experience and drive business growth.",
            'experience' => "• Led development of microservices architecture serving 1M+ daily users, resulting in 40% improved system performance\n• Collaborated with product managers and designers to deliver 15+ feature releases, increasing user engagement by 25%\n• Mentored 3 junior developers and established code review processes that reduced bugs by 30%",
            'cover_letter' => "Dear Hiring Manager,\n\nI am excited to apply for the Software Engineer position at your company. With my extensive experience in full-stack development and passion for creating innovative solutions, I am confident I would be a valuable addition to your team.\n\nIn my previous role, I successfully led the development of scalable applications that served millions of users daily. My expertise in modern technologies and collaborative approach to problem-solving align perfectly with your requirements.\n\nI would welcome the opportunity to discuss how my skills and experience can contribute to your team's success.\n\nBest regards,\n[Your Name]"
        ];

        // Simulate API delay
        usleep(500000); // 0.5 seconds

        // Return appropriate response based on prompt content
        if (strpos($prompt, 'summary') !== false) {
            return $responses['summary'];
        } elseif (strpos($prompt, 'experience') !== false) {
            return $responses['experience'];
        } else {
            return $responses['cover_letter'];
        }
    }

    private function extractResumeText($resume)
    {
        $text = "{$resume->first_name} {$resume->last_name}\n";
        $text .= "{$resume->email}\n";
        $text .= "{$resume->phone}\n\n";
        
        if ($resume->summary) {
            $text .= "SUMMARY:\n{$resume->summary}\n\n";
        }

        // Add experiences
        foreach ($resume->resumeExperiences as $exp) {
            $text .= "EXPERIENCE:\n";
            $text .= "{$exp->job_title} at {$exp->company_name}\n";
            $text .= "{$exp->description}\n\n";
        }

        // Add education
        foreach ($resume->resumeEducations as $edu) {
            $text .= "EDUCATION:\n";
            $text .= "{$edu->degree} in {$edu->field_of_study}\n";
            $text .= "{$edu->institution}\n\n";
        }

        // Add skills
        $skills = $resume->resumeSkills->pluck('name')->implode(', ');
        if ($skills) {
            $text .= "SKILLS:\n{$skills}\n\n";
        }

        return $text;
    }

    private function performATSAnalysis($resumeText, $jobDescription)
    {
        // Mock ATS analysis - replace with actual implementation
        return [
            'score' => rand(65, 95),
            'feedback' => [
                'Strong keyword match for technical skills',
                'Good use of action verbs',
                'Clear formatting and structure'
            ],
            'suggestions' => [
                'Add more industry-specific keywords',
                'Include quantifiable achievements',
                'Optimize section headers'
            ],
            'missing_keywords' => [
                'cloud computing',
                'agile methodology',
                'project management'
            ]
        ];
    }

    private function getSkillRecommendations($data)
    {
        // Mock skill recommendations - replace with actual implementation
        $skillSets = [
            'entry' => [
                ['name' => 'JavaScript', 'category' => 'Programming', 'importance' => 'high', 'reason' => 'Essential for modern web development'],
                ['name' => 'Git', 'category' => 'Tools', 'importance' => 'high', 'reason' => 'Version control is fundamental'],
                ['name' => 'HTML/CSS', 'category' => 'Frontend', 'importance' => 'high', 'reason' => 'Core web technologies']
            ],
            'mid' => [
                ['name' => 'React', 'category' => 'Frontend', 'importance' => 'high', 'reason' => 'Popular framework for UI development'],
                ['name' => 'Node.js', 'category' => 'Backend', 'importance' => 'medium', 'reason' => 'Server-side JavaScript runtime'],
                ['name' => 'AWS', 'category' => 'Cloud', 'importance' => 'high', 'reason' => 'Leading cloud platform']
            ],
            'senior' => [
                ['name' => 'System Design', 'category' => 'Architecture', 'importance' => 'high', 'reason' => 'Critical for senior roles'],
                ['name' => 'Leadership', 'category' => 'Soft Skills', 'importance' => 'high', 'reason' => 'Team management responsibilities'],
                ['name' => 'Microservices', 'category' => 'Architecture', 'importance' => 'medium', 'reason' => 'Modern application architecture']
            ]
        ];

        return $skillSets[$data['experience_level']] ?? $skillSets['mid'];
    }

    private function performResumeAnalysis($resumeText)
    {
        // Mock resume analysis - replace with actual implementation
        return [
            'overall_score' => rand(70, 90),
            'feedback' => [
                'content' => 'Strong technical background with relevant experience',
                'formatting' => 'Clean and professional layout',
                'keywords' => 'Good use of industry keywords',
                'length' => 'Appropriate length for experience level'
            ],
            'suggestions' => [
                'Add more quantifiable achievements',
                'Include relevant certifications',
                'Optimize for ATS scanning',
                'Consider adding a skills section'
            ]
        ];
    }
}