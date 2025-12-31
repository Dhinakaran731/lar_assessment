<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Completed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Logo Header (Matching dashboard blue) -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-16 h-16 mx-auto mb-3 rounded-lg shadow-lg">
            <h2 class="text-xl font-bold">Assessment Platform</h2>
        </div>
        
        <!-- Content -->
        <div class="p-8">
            <!-- Success Icon (Dashboard green) -->
            <div class="w-20 h-20 bg-emerald-50 border-4 border-emerald-200 rounded-2xl mx-auto mb-6 flex items-center justify-center">
                <i class="fas fa-check-circle text-3xl text-emerald-600"></i>
            </div>
            
            <!-- Title (Dashboard style) -->
            <h1 class="text-3xl font-bold text-gray-900 mb-3">Already completed!</h1>
            <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-sm mx-auto">
                You've successfully completed this assessment.
            </p>
            
            <!-- Assessment Name -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 mb-8 text-center">
                <p class="text-sm font-medium text-gray-500 mb-2">Assessment</p>
                <p class="text-xl font-semibold text-gray-900">{{ $assessment->name ?? 'Technical Assessment' }}</p>
            </div>
            
            <!-- Actions (Dashboard buttons style) -->
            <div class="space-y-3">

                
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Are you sure you want to logout?')"
                            class="w-full bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold py-3.5 px-6 rounded-lg text-lg border border-gray-300 shadow-sm hover:shadow-md transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
            
            <p class="text-xs text-gray-400 mt-6 text-center">
                Thank you for completing the assessment
            </p>
        </div>
    </div>
</body>
</html>
