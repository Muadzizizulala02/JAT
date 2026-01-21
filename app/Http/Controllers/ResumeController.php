<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResumeRequest;
use App\Models\Resume;
use App\Services\AiAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Smalot\PdfParser\Parser;

class ResumeController extends Controller
{
    protected AiAnalysisService $aiService;

    public function __construct(AiAnalysisService $aiService)
    {
        // Note: Authentication is handled via route middleware in routes/web.php
        $this->aiService = $aiService;
    }

    /**
     * Display a listing of the user's resumes (Dashboard).
     */
    public function index(): View
    {
        $resumes = Auth::user()
            ->resumes()
            ->latest()
            ->paginate(10);

        return view('resumes.index', compact('resumes'));
    }

    /**
     * Show the form for uploading a new resume.
     */
    public function create(): View
    {
        return view('resumes.create');
    }

    public function destroy(Resume $resume)
{
    // 1. Delete the physical file from storage
    // Change 'file_path' to whatever your column name is (e.g., 'path', 'filename')
    if ($resume->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($resume->file_path)) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($resume->file_path);
    }

    // 2. Delete the record from the database
    $resume->delete();

    // 3. Redirect back with a success message
    return redirect()->route('resumes.index')
        ->with('success', 'Resume deleted successfully.');
}

    /**
     * Store a newly uploaded resume.
     */
    public function store(StoreResumeRequest $request): RedirectResponse
    {
        $file = $request->file('resume');
        $user = Auth::user();

        // Store the file in storage/app/resumes directory
        $filePath = $file->store('resumes', 'local');
        $originalFilename = $file->getClientOriginalName();

        // Extract text from PDF
        $extractedText = $this->extractPdfText($file->getRealPath());

        if ($extractedText === null) {
            Storage::disk('local')->delete($filePath);
            return back()
                ->withErrors(['resume' => 'Unable to extract text from PDF. Please ensure it is a valid PDF file.'])
                ->withInput();
        }

        // Create the resume record
        $resume = Resume::create([
            'user_id' => $user->id,
            'original_filename' => $originalFilename,
            'file_path' => $filePath,
            'extracted_text' => $extractedText,
        ]);

        return redirect()
            ->route('resumes.show', $resume)
            ->with('success', 'Resume uploaded successfully! You can now analyze it.');
    }

    /**
     * Display the specified resume with its analysis.
     */
    public function show(Resume $resume): View
    {
        // Ensure the user owns this resume
        $this->authorize('view', $resume);

        return view('resumes.show', compact('resume'));
    }

    /**
     * Analyze the resume using AI and update the record.
     */
    public function analyze(Resume $resume): RedirectResponse
    {
        // Ensure the user owns this resume
        $this->authorize('update', $resume);

        // Check if AI service is available
        if (!$this->aiService->isAvailable()) {
            return back()
                ->withErrors(['ai_service' => 'AI service is currently unavailable. Please ensure Ollama is running and configured.']);
        }

        // Check if text extraction was successful
        if (empty($resume->extracted_text)) {
            return back()
                ->withErrors(['analysis' => 'Cannot analyze resume without extracted text.']);
        }

        // Analyze the resume
        $analysis = $this->aiService->analyzeResume($resume->extracted_text);

        if ($analysis === null) {
            return back()
                ->withErrors(['analysis' => 'AI analysis failed. Please try again later.']);
        }

        // Update the resume with AI analysis
        $resume->update([
            'ai_analysis' => $analysis,
        ]);

        return redirect()
            ->route('resumes.show', $resume)
            ->with('success', 'Resume analyzed successfully!');
    }

    /**
     * Extract text from a PDF file.
     *
     * @param string $filePath Path to the PDF file
     * @return string|null Extracted text or null on failure
     */
    protected function extractPdfText(string $filePath): ?string
    {
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);
            $text = $pdf->getText();

            // Clean up the text (remove excessive whitespace, normalize)
            $text = preg_replace('/\s+/', ' ', $text); // Replace multiple spaces with single space
            $text = trim($text);

            return !empty($text) ? $text : null;
        } catch (\Exception $e) {
            Log::error('PDF text extraction failed', [
                'file_path' => $filePath,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}

