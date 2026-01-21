<x-app-layout>
    {{-- Header: Kept, but cleaned up to sync with Nav --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-black text-3xl text-gray-900 leading-tight flex items-center gap-2">
                    {{-- Icon Box --}}
                    <span class="flex items-center justify-center w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl">
                        📂
                    </span>
                    {{ __('My Resumes') }}
                </h2>
                <p class="text-sm font-medium text-gray-500 mt-2 ml-1">Manage and analyze your career docs 🚀</p>
            </div>
            
            {{-- Primary Action - The ONLY Gradient Element --}}
            <a href="{{ route('resumes.create') }}" class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-full shadow-lg shadow-indigo-500/30 transform hover:-translate-y-1 transition-all duration-300">
                <svg class="w-5 h-5 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Upload Resume
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl overflow-hidden shadow-sm">
                    <x-alert-message type="success" :message="session('success')" />
                </div>
            @endif

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="space-y-2 mb-6">
                    @foreach ($errors->all() as $error)
                        <div class="rounded-2xl overflow-hidden">
                            <x-alert-message type="error" :message="$error" />
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Resumes Grid --}}
            @if($resumes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                    @foreach($resumes as $resume)
                        <div class="bg-white rounded-[2rem] shadow-[0_3px_20px_rgb(0,0,0,0.05)] border border-gray-100 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 transform hover:-translate-y-2 flex flex-col relative overflow-hidden group">
                            
                            {{-- Decorative Gradient Blob at top (Subtle) --}}
                            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-24 h-24 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 opacity-50 blur-xl group-hover:scale-150 transition-transform duration-500"></div>

                            <div class="p-7 flex flex-col h-full relative z-10">
                                <div class="flex items-start justify-between mb-5">
                                    {{-- Icon --}}
                                    <div class="w-14 h-14 bg-gradient-to-tr from-indigo-50 to-purple-50 border border-indigo-100 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:rotate-3 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>

                                    {{-- Status --}}
                                    @if($resume->ai_analysis)
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200 flex items-center gap-1.5">
                                            <span>✨</span> Analyzed
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200 flex items-center gap-1.5">
                                            <span>⏳</span> Pending
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-xl font-extrabold text-gray-800 mb-2 truncate tracking-tight" title="{{ $resume->original_filename }}">
                                    {{ $resume->original_filename }}
                                </h3>

                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-6 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $resume->created_at->format('M d, Y') }}
                                </p>

                                <div class="mt-auto flex items-center gap-3">
                                    {{-- View --}}
                                    <a href="{{ route('resumes.show', $resume) }}" class="flex-1 text-center px-4 py-2.5 bg-indigo-50 hover:bg-indigo-500 hover:text-white text-indigo-700 font-bold rounded-xl transition-all duration-300">
                                        View Details
                                    </a>
                                    {{-- Delete --}}
                                    <form action="{{ route('resumes.destroy', $resume) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this resume?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-11 h-11 flex items-center justify-center text-red-500 bg-red-50 hover:bg-red-500 hover:text-white rounded-xl transition-all duration-300" title="Delete Resume">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-center">
                    {{ $resumes->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden relative">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400"></div>
                    <div class="p-16 text-center">
                        <div class="mx-auto w-24 h-24 bg-gradient-to-tr from-indigo-100 to-purple-100 rounded-full flex items-center justify-center mb-6 animate-bounce">
                            <span class="text-4xl">📄</span>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-3">No Resumes Yet?</h3>
                        <p class="text-gray-500 mb-8 max-w-md mx-auto font-medium">
                            Don't be shy! Upload your resume and let our AI work its magic. 🪄
                        </p>
                        <a href="{{ route('resumes.create') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold rounded-full shadow-xl shadow-indigo-500/30 transform hover:-translate-y-1 transition-all duration-300">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Start Your Journey
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>