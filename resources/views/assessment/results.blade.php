<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assessment Results - {{ $assessment->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Assessment Results</h1>
                    <p class="text-sm text-gray-600">{{ $assessment->name }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <div class="text-sm text-gray-500">Completed</div>
                        <div class="text-sm font-semibold text-gray-900">{{ $userAssessment->ended_at->format('M d, Y - h:i A') }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 px-4 rounded-lg transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-8 max-w-5xl">
        
        <!-- Score Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 mb-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                
                <!-- Score Display -->
                <div class="text-center md:text-left flex-1">
                    <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold mb-3
                        {{ $isPassed ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $isPassed ? 'Passed' : 'Not Passed' }}
                    </div>
                    <div class="flex items-baseline gap-2 mb-2">
                        <span class="text-5xl font-bold text-gray-900">{{ number_format($percentage, 1) }}%</span>
                        <span class="text-xl text-gray-500">/ {{ $assessment->pass_percentage }}%</span>
                    </div>
                    <p class="text-gray-600">
                        You answered <span class="font-semibold text-gray-900">{{ $userAssessment->score }}</span> out of 
                        <span class="font-semibold text-gray-900">{{ count($userAssessment->selected_questions) }}</span> questions correctly
                    </p>
                </div>

                <!-- Visual Progress Circle -->
                <div class="relative w-40 h-40">
                    <svg class="transform -rotate-90 w-40 h-40">
                        <circle cx="80" cy="80" r="70" stroke="#e5e7eb" stroke-width="12" fill="none" />
                        <circle cx="80" cy="80" r="70" 
                                stroke="{{ $isPassed ? '#10b981' : '#ef4444' }}" 
                                stroke-width="12" 
                                fill="none"
                                stroke-dasharray="439.6"
                                stroke-dashoffset="{{ 439.6 - (439.6 * $percentage / 100) }}"
                                stroke-linecap="round" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">{{ $userAssessment->score }}</div>
                            <div class="text-sm text-gray-500">/ {{ count($userAssessment->selected_questions) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="text-sm text-gray-600 mb-1">Correct</div>
                <div class="text-2xl font-bold text-green-600">{{ $userAssessment->score }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="text-sm text-gray-600 mb-1">Incorrect</div>
                <div class="text-2xl font-bold text-red-600">{{ count($userAssessment->selected_questions) - $userAssessment->score }}</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="text-sm text-gray-600 mb-1">Duration</div>
                <div class="text-2xl font-bold text-gray-900">{{ $assessment->duration_minutes }}m</div>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <div class="text-sm text-gray-600 mb-1">Accuracy</div>
                <div class="text-2xl font-bold text-blue-600">{{ number_format($percentage, 0) }}%</div>
            </div>
        </div>

        <!-- Question Review -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Question Review</h2>
            
            <div class="space-y-3">
                @foreach($userAssessment->selected_questions as $index => $questionId)
                    @php
                        $question = \App\Models\Question::with('options')->find($questionId);
                        $userAnswer = $userAssessment->user_answers[$questionId] ?? null;
                        $correctOption = $question->options->where('is_correct', true)->first();
                        $isCorrect = $correctOption && $userAnswer == $correctOption->order;
                        $userAnswerOption = $question->options->where('order', $userAnswer)->first();
                    @endphp

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button type="button" 
                                onclick="toggleQuestion({{ $index }})"
                                class="w-full px-4 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors bg-white">
                            <div class="flex items-center gap-3 flex-1 text-left">
                                <div class="flex items-center justify-center w-8 h-8 rounded-lg font-semibold text-sm
                                    {{ $isCorrect ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-gray-900 line-clamp-1">{{ $question->question }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($isCorrect)
                                        <span class="text-green-600 font-semibold text-sm">✓</span>
                                    @else
                                        <span class="text-red-600 font-semibold text-sm">✗</span>
                                    @endif
                                    <svg class="w-5 h-5 text-gray-400 transform transition-transform" id="arrow-{{ $index }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </button>

                        <div id="content-{{ $index }}" class="hidden border-t border-gray-200">
                            <div class="p-4 bg-gray-50 space-y-4">
                                <div>
                                    <div class="text-sm font-semibold text-gray-700 mb-2">Question</div>
                                    <div class="text-gray-900 bg-white p-3 rounded-lg border border-gray-200">{{ $question->question }}</div>
                                </div>

                                <div>
                                    <div class="text-sm font-semibold text-gray-700 mb-2">Options</div>
                                    <div class="space-y-2">
                                        @foreach($question->options as $option)
                                            @php
                                                $isUserAnswer = $userAnswer == $option->order;
                                                $isCorrectAnswer = $option->is_correct;
                                            @endphp
                                            
                                            <div class="p-3 rounded-lg border-2 bg-white
                                                @if($isCorrectAnswer)
                                                    border-green-400
                                                @elseif($isUserAnswer && !$isCorrectAnswer)
                                                    border-red-400
                                                @else
                                                    border-gray-200
                                                @endif
                                            ">
                                                <div class="flex items-start gap-2">
                                                    <span class="font-semibold text-gray-700">{{ chr(64 + $option->order) }}.</span>
                                                    <div class="flex-1">
                                                        <span class="text-gray-900">{{ $option->option_text }}</span>
                                                        @if($isCorrectAnswer || ($isUserAnswer && !$isCorrectAnswer))
                                                            <div class="flex gap-2 mt-1.5">
                                                                @if($isCorrectAnswer)
                                                                    <span class="text-xs font-medium text-green-700">✓ Correct Answer</span>
                                                                @endif
                                                                @if($isUserAnswer && !$isCorrectAnswer)
                                                                    <span class="text-xs font-medium text-red-700">✗ Your Answer</span>
                                                                @elseif($isUserAnswer && $isCorrectAnswer)
                                                                    <span class="text-xs font-medium text-green-700">Your Answer</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                @if(!$userAnswer)
                                    <div class="p-3 bg-yellow-50 border border-yellow-300 rounded-lg">
                                        <p class="text-sm text-yellow-800 font-medium">⚠ Not answered</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <script>
        function toggleQuestion(index) {
            const content = document.getElementById(`content-${index}`);
            const arrow = document.getElementById(`arrow-${index}`);
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }
    </script>
</body>
</html>