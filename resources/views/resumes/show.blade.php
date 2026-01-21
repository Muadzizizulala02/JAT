<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ __('Resume Details') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Review and analyze your resume</p>
            </div>
            <a href="{{ route('resumes.index') }}" class="text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Resumes
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Success/Error Messages --}}
            @if (session('success'))
                <x-alert-message type="success" :message="session('success')" />
            @endif

            @if ($errors->any())
                <div class="space-y-2">
                    @foreach ($errors->all() as $error)
                        <x-alert-message type="error" :message="$error" />
                    @endforeach
                </div>
            @endif

            {{-- Resume Information Card --}}
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $resume->original_filename }}</h3>
                                <p class="text-sm text-gray-500">Uploaded {{ $resume->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                        @if($resume->ai_analysis)
                            <span class="px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-800 border border-green-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Analyzed
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- AI Analysis Section --}}
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-1">AI Analysis</h3>
                            <p class="text-sm text-gray-500">AI-powered insights about your resume</p>
                        </div>
                        @if(!$resume->ai_analysis)
                            {{-- Single Analyze Button - Only one button, positioned in header --}}
                            <form method="POST" action="{{ route('resumes.analyze', $resume) }}" id="analyzeForm" class="inline">
                                @csrf
                                <button 
                                    type="submit" 
                                    id="analyzeButton"
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                >
                                    <svg id="analyzeIcon" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span id="analyzeText">Analyze Resume</span>
                                    <svg id="analyzeSpinner" class="hidden w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($resume->ai_analysis)
                        {{-- Analysis Results with Modern Card Layout --}}
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            {{-- Strengths --}}
                            <x-analysis-section 
                                type="strength"
                                title="Strengths"
                                :items="$resume->ai_analysis['strengths'] ?? []"
                            />

                            {{-- Improvements --}}
                            <x-analysis-section 
                                type="improvement"
                                title="Improvements"
                                :items="$resume->ai_analysis['improvements'] ?? []"
                            />

                            {{-- Skill Gaps --}}
                            <x-analysis-section 
                                type="skill_gap"
                                title="Skill Gaps"
                                :items="$resume->ai_analysis['skill_gaps'] ?? []"
                            />
                        </div>
                    @else
                        {{-- No Analysis State - Centered Empty State --}}
                        <div class="text-center py-12">
                            <div class="mx-auto w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Ready for Analysis</h4>
                            <p class="text-gray-500 max-w-md mx-auto mb-6">
                                Click the "Analyze Resume" button above to get AI-powered feedback on your resume strengths, areas for improvement, and skill gaps.
                            </p>
                            <p class="text-xs text-gray-400">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Requires Ollama running locally with a model installed (e.g., llama2, llama3, mistral)
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Extracted Text Preview (Collapsible/Expandable) --}}
            @if($resume->extracted_text)
                <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="text-lg font-bold text-gray-900">Extracted Text</h3>
                            </div>
                            <button onclick="toggleTextPreview()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
                                <span id="toggleText">Show Preview</span>
                                <svg id="toggleIcon" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div id="textPreview" class="hidden p-6">
                        <div class="bg-gray-50 rounded-lg p-4 max-h-96 overflow-y-auto border border-gray-200">
                            <pre class="whitespace-pre-wrap text-sm text-gray-700 font-mono leading-relaxed">{{ Str::limit($resume->extracted_text, 2000) }}</pre>
                            @if(strlen($resume->extracted_text) > 2000)
                                <p class="text-xs text-gray-500 mt-3 italic">... (showing first 2000 characters)</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- JavaScript for loading states and duplicate prevention --}}
    <script>
        // Handle analyze form submission with loading state
        document.getElementById('analyzeForm')?.addEventListener('submit', function(e) {
            const button = document.getElementById('analyzeButton');
            const icon = document.getElementById('analyzeIcon');
            const text = document.getElementById('analyzeText');
            const spinner = document.getElementById('analyzeSpinner');

            // Disable button and show loading state
            button.disabled = true;
            icon.classList.add('hidden');
            spinner.classList.remove('hidden');
            text.textContent = 'Analyzing...';

            // Prevent form resubmission if user clicks again
            this.addEventListener('submit', function(e) {
                e.preventDefault();
                return false;
            }, { once: true });
        });

        // Toggle text preview visibility
        function toggleTextPreview() {
            const preview = document.getElementById('textPreview');
            const toggleText = document.getElementById('toggleText');
            const toggleIcon = document.getElementById('toggleIcon');
            
            preview.classList.toggle('hidden');
            
            if (preview.classList.contains('hidden')) {
                toggleText.textContent = 'Show Preview';
                toggleIcon.classList.remove('rotate-180');
            } else {
                toggleText.textContent = 'Hide Preview';
                toggleIcon.classList.add('rotate-180');
            }
        }
    </script>
</x-app-layout>
