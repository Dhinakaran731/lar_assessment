<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Resume Status</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-2xl">
        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Resume Analysis</h1>
                <p class="text-gray-500 text-sm mt-1">Step 2 of 2</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="text-gray-500 hover:text-red-600 text-sm font-medium transition-colors flex items-center gap-1"
                        aria-label="Logout">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

        {{-- Status Card --}}
        <div class="mb-6">
            @if($resume->is_valid)
                {{-- Valid Status --}}
                <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-r-lg">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-green-800 mb-1">Resume Approved</h2>
                            <p class="text-green-700 text-sm">Your resume meets the requirements. You can proceed to the assessment.</p>
                        </div>
                    </div>
                </div>
            @else
                {{-- Invalid Status --}}
                <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-r-lg">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-red-800 mb-1">Requirements Not Met</h2>
                            <p class="text-red-700 text-sm">Your resume does not meet the minimum skill requirements. Please upload an updated resume.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Score Display --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-3">
                Skill Score Analysis
            </label>
            
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-gray-700">Your Score</span>
                    <span class="text-2xl font-bold {{ $resume->is_valid ? 'text-green-600' : 'text-red-600' }}">
                        {{ $resume->skill_score }} / 200
                    </span>
                </div>
                
                <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden mb-3">
                    <div id="progress-bar" 
                         class="h-full rounded-full transition-all duration-1000 ease-out {{ $resume->is_valid ? 'bg-green-500' : 'bg-red-500' }}" 
                         data-width="{{ min(100, ($resume->skill_score / 200) * 100) }}" 
                         style="width: 0%">
                    </div>
                </div>
                
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-600">Required: {{ $resume->threshold_score }} points</span>
                    @if($resume->is_valid)
                        <span class="text-green-600 font-semibold">
                            +{{ $resume->skill_score - $resume->threshold_score }} above minimum
                        </span>
                    @else
                        <span class="text-red-600 font-semibold">
                            {{ $resume->threshold_score - $resume->skill_score }} points short
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Matched Skills Section --}}
        @php
            $skills = [];
            if($resume->matched_skills) {
                $skills = is_array($resume->matched_skills) 
                    ? $resume->matched_skills 
                    : json_decode($resume->matched_skills, true) ?? [];
            }
        @endphp

        @if(!empty($skills))
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-3">
                    Detected Skills ({{ count($skills) }})
                </label>
                
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                    <div class="flex flex-wrap gap-2">
                        @foreach($skills as $skill)
                            <div class="bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-sm font-medium flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ ucfirst($skill['name']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-yellow-800 text-sm font-medium">No skills detected in your resume.</p>
                        <p class="text-yellow-700 text-xs mt-1">Make sure your resume includes relevant technical skills.</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Action Buttons --}}
        @if($resume->is_valid)
            <button onclick="window.location.href='{{ route('assessment.instructions') }}'" 
                    class="w-full bg-blue-600 text-white py-3.5 px-4 rounded-xl font-semibold hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2 mb-4">
                <span>Continue to Assessment</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
            
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-blue-900 mb-1">Assessment Information</p>
                        <ul class="text-xs text-blue-800 space-y-1">
                            <li>• 20 multiple choice questions</li>
                            <li>• 15 minutes time limit</li>
                            <li>• Questions based on your skills</li>
                        </ul>
                    </div>
                </div>
            </div>
        @else
            <button onclick="window.location.href='{{ route('resume.upload') }}'" 
                    class="w-full bg-blue-600 text-white py-3.5 px-4 rounded-xl font-semibold hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-all shadow-lg hover:shadow-xl flex items-center justify-center gap-2 mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span>Upload New Resume</span>
            </button>
            
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-orange-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-orange-900 mb-1">Suggestions to Improve</p>
                        <ul class="text-xs text-orange-800 space-y-1">
                            <li>• Add more technical skills relevant to the role</li>
                            <li>• Include certifications and project experience</li>
                            <li>• Ensure skills are clearly listed in your resume</li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Footer --}}

    </div>

    <script>
        // Animate progress bar on page load
        document.addEventListener('DOMContentLoaded', function() {
            const progressBar = document.getElementById('progress-bar');
            
            if (progressBar) {
                const targetWidth = progressBar.getAttribute('data-width');
                setTimeout(() => {
                    progressBar.style.width = targetWidth + '%';
                }, 100);
            }
        });
    </script>
</body>
</html>