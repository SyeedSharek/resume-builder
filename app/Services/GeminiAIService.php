<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    private $apiKey;
    private $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    public function generateContent(string $prompt, string $type): array
    {
        try {
            $response = Http::timeout(30)
                ->withOptions([
                    'verify' => false, // Disable SSL verification for local development
                    'curl' => [
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_SSL_VERIFYHOST => false,
                    ]
                ])
                ->post($this->baseUrl . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $this->buildPrompt($prompt, $type)]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => 1024,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
                return $this->parseResponse($content, $type);
            }

            Log::error('Gemini API Error Response: ' . $response->body());
            return ['error' => 'Failed to generate content: ' . $response->status()];
        } catch (\Exception $e) {
            Log::error('Gemini AI Error: ' . $e->getMessage());
            Log::error('Gemini AI Stack Trace: ' . $e->getTraceAsString());
            return ['error' => 'AI service unavailable: ' . $e->getMessage()];
        }
    }

    private function buildPrompt(string $userPrompt, string $type): string
    {
        $prompts = [
            'experience' => "Based on this job experience prompt: '{$userPrompt}', generate professional content in JSON format with keys: job_title, company_name, location, employment_type, description. Make the description achievement-focused with metrics.",
            'education' => "Based on this education prompt: '{$userPrompt}', generate content in JSON format with keys: institution, degree, field_of_study, grade, location, description. Include relevant coursework and achievements.",
            'project' => "Based on this project prompt: '{$userPrompt}', generate content in JSON format with keys: title, technologies, description, status. Focus on technical achievements and impact.",
            'skill' => "Based on this skill prompt: '{$userPrompt}', generate content in JSON format with keys: name, level, category, years_experience. Categorize appropriately.",
            'certification' => "Based on this certification prompt: '{$userPrompt}', generate content in JSON format with keys: name, issuing_organization, description. Include relevant details about the certification value.",
            'award' => "Based on this award prompt: '{$userPrompt}', generate content in JSON format with keys: title, issuer, description. Highlight the achievement and its significance.",
            'volunteering' => "Based on this volunteering prompt: '{$userPrompt}', generate content in JSON format with keys: role, organization, location, cause, description. Emphasize impact and leadership.",
            'publication' => "Based on this publication prompt: '{$userPrompt}', generate content in JSON format with keys: title, publisher, authors, description. Make it academic and professional.",
            'reference' => "Based on this reference prompt: '{$userPrompt}', generate content in JSON format with keys: name, title, company, relationship, notes. Keep it professional.",
            'hobby' => "Based on this hobby prompt: '{$userPrompt}', generate content in JSON format with keys: name, category, description. Make it relevant to professional development.",
            'language' => "Based on this language prompt: '{$userPrompt}', generate content in JSON format with keys: name, proficiency, certification. Use standard proficiency levels."
        ];

        return $prompts[$type] ?? "Generate professional resume content based on: {$userPrompt}";
    }

    private function parseResponse(string $content, string $type): array
    {
        // Extract JSON from response
        preg_match('/\{.*\}/s', $content, $matches);
        
        if (empty($matches)) {
            return ['error' => 'Invalid response format'];
        }

        $json = json_decode($matches[0], true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Failed to parse response'];
        }

        return ['success' => true, 'data' => $json];
    }
}