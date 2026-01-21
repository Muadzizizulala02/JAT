<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiAnalysisService
{
    /**
     * The base URL for the Ollama API.
     * Default: http://localhost:11434
     * This can be configured in .env as OLLAMA_API_URL
     */
    protected string $apiUrl;

    /**
     * The AI model to use for analysis.
     * Default: llama2 (or llama3, mistral, etc.)
     * This can be configured in .env as OLLAMA_MODEL
     */
    protected string $model;

    public function __construct()
    {
        $this->apiUrl = config('services.ollama.url', 'http://localhost:11434');
        $this->model = config('services.ollama.model', 'llama2');
    }

    /**
     * Analyze a resume's extracted text and return AI feedback.
     *
     * @param string $resumeText The extracted text from the PDF resume
     * @return array|null Returns structured analysis or null on error
     */
    public function analyzeResume(string $resumeText): ?array
    {
        try {
            $prompt = $this->buildAnalysisPrompt($resumeText);

            $response = Http::timeout(60) // 60 second timeout for AI processing
                ->post("{$this->apiUrl}/api/generate", [
                    'model' => $this->model,
                    'prompt' => $prompt,
                    'stream' => false,
                    'format' => 'json', // Request JSON response for easier parsing
                ]);

            if (!$response->successful()) {
                Log::error('Ollama API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            $responseData = $response->json();
            $aiResponse = $responseData['response'] ?? '';

            // Try to parse JSON from the response
            $analysis = $this->parseAiResponse($aiResponse);

            return $analysis;

        } catch (\Exception $e) {
            Log::error('Error analyzing resume with AI', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return null;
        }
    }

    /**
     * Build the prompt to send to the AI for resume analysis.
     *
     * @param string $resumeText
     * @return string
     */
    protected function buildAnalysisPrompt(string $resumeText): string
    {
        // Limit resume text to avoid token limits (keep first 3000 characters)
        $truncatedText = mb_substr($resumeText, 0, 3000);

        return <<<PROMPT
Analyze the following resume text and provide feedback in JSON format.

Resume Text:
{$truncatedText}

Please provide your analysis as a JSON object with the following structure:
{
    "strengths": ["strength1", "strength2", "strength3"],
    "improvements": ["improvement1", "improvement2", "improvement3"],
    "skill_gaps": ["missing skill1", "missing skill2"]
}

Guidelines:
- Strengths: List 3-5 key strengths found in the resume
- Improvements: List 3-5 concrete suggestions to improve the resume
- Skill Gaps: List 2-4 skills that seem missing or could be stronger

Return ONLY the JSON object, no additional text.
PROMPT;
    }

    /**
     * Parse the AI response and extract structured data.
     *
     * @param string $response
     * @return array|null
     */
    protected function parseAiResponse(string $response): ?array
    {
        // Try to extract JSON from the response
        // Sometimes the AI wraps it in markdown code blocks or adds extra text
        if (preg_match('/\{[\s\S]*\}/', $response, $matches)) {
            $jsonString = $matches[0];
            $decoded = json_decode($jsonString, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                // Ensure all required keys exist
                return [
                    'strengths' => $decoded['strengths'] ?? [],
                    'improvements' => $decoded['improvements'] ?? [],
                    'skill_gaps' => $decoded['skill_gaps'] ?? [],
                ];
            }
        }

        // Fallback: if JSON parsing fails, create a structured response
        return [
            'strengths' => ['Unable to parse AI response'],
            'improvements' => ['The AI analysis could not be parsed properly'],
            'skill_gaps' => [],
        ];
    }

    /**
     * Check if the Ollama service is available.
     *
     * @return bool
     */
    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(5)
                ->get("{$this->apiUrl}/api/tags");

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}
