<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ __('Upload Resume') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Upload a PDF resume for AI analysis</p>
            </div>
            <a href="{{ route('resumes.index') }}"
                class="text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Resumes
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                <div class="p-8">
                    {{-- Header Section --}}
                    <div class="text-center mb-8">
                        <div
                            class="mx-auto w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Upload Your Resume</h3>
                        <p class="text-gray-600">
                            Select a PDF file from your computer. We'll extract the text and provide AI-powered
                            analysis.
                        </p>
                    </div>

                    {{-- Error Messages --}}
                    @if ($errors->any())
                        <div class="space-y-2 mb-6">
                            @foreach ($errors->all() as $error)
                                <x-alert-message type="error" :message="$error" />
                            @endforeach
                        </div>
                    @endif

                    {{-- Upload Form --}}
                    <form method="POST" action="{{ route('resumes.store') }}" enctype="multipart/form-data"
                        class="space-y-6" id="uploadForm">
                        @csrf

                        {{-- File Input with Modern Styling --}}
                        {{-- File Input with Modern Styling --}}
                        <div>
                            <label for="resume" class="block text-sm font-semibold text-gray-700 mb-2">
                                Resume File (PDF)
                            </label>
                            <div
                                class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-400 transition-colors duration-200">
                                <div class="space-y-1 text-center w-full">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                    {{-- FIXED: Added 'justify-center' here --}}
                                    <div class="flex justify-center text-sm text-gray-600">
                                        <label for="resume"
                                            class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                            <span>Choose a file</span>
                                            <input id="resume" name="resume" type="file" accept=".pdf"
                                                class="sr-only" required onchange="displayFileName(this)">
                                        </label>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>

                                    <p id="fileName" class="text-xs text-gray-500 mt-2 min-h-[1rem]"></p>
                                    {{-- Added min-h to prevent jump --}}
                                    <p class="text-xs text-gray-500">
                                        PDF up to 10MB
                                    </p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('resume')" class="mt-2" />
                        </div>

                        {{-- Info Box --}}
                        <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 flex items-start gap-3">
                            <svg class="w-5 h-5 text-indigo-600 flex-shrink-0 mt-0.5" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div class="text-sm text-indigo-700">
                                <p class="font-semibold mb-1">What happens next?</p>
                                <p>We'll extract text from your PDF, and you can then analyze it with AI to get
                                    personalized feedback on strengths, improvements, and skill gaps.</p>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex items-center gap-4 pt-4">
                            <button type="submit"
                                class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                Upload Resume
                            </button>
                            <a href="{{ route('resumes.index') }}"
                                class="px-6 py-3 text-gray-600 hover:text-gray-900 font-medium transition-colors duration-200">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript for file name display --}}
    <script>
        function displayFileName(input) {
            const fileNameDisplay = document.getElementById('fileName');
            if (input.files && input.files[0]) {
                fileNameDisplay.textContent = 'Selected: ' + input.files[0].name;
                fileNameDisplay.classList.remove('text-gray-500');
                fileNameDisplay.classList.add('text-indigo-600', 'font-medium');
            } else {
                fileNameDisplay.textContent = '';
            }
        }
    </script>
</x-app-layout>
