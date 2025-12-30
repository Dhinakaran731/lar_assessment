@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-6 py-8 max-w-6xl">
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Import Questions</h1>
        <p class="text-gray-600">Bulk upload questions using CSV file format</p>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-green-700 text-sm font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-red-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="flex-1">
                    @foreach($errors->all() as $error)
                        <p class="text-red-700 text-sm font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Left Column: Upload Form --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Upload Card --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Upload CSV File</h2>
                
                <form method="POST" action="/admin/questions/upload" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="csv-input" class="block text-sm font-medium text-gray-700 mb-2">
                            Select CSV File
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="file" 
                                   id="csv-input"
                                   name="csv" 
                                   accept=".csv" 
                                   required
                                   onchange="updateFileName()"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none hover:bg-gray-100 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 file:cursor-pointer">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">CSV files only. Maximum file size: 5MB</p>
                        <div id="file-name" class="mt-2 text-sm text-gray-700 font-medium hidden"></div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" 
                                id="submit-btn"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span id="btn-text">Upload & Import</span>
                        </button>
                        <a href="/admin/questions" 
                           class="bg-white hover:bg-gray-50 text-gray-700 font-semibold py-2.5 px-6 rounded-lg border border-gray-300 transition-colors flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- Example CSV Content --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Example CSV Format</h3>
                
                {{-- Header Row Example --}}
                <div class="mb-4">
                    <div class="text-xs font-semibold text-gray-700 mb-2">Header Row:</div>
                    <div class="bg-gray-900 rounded-lg p-3 overflow-x-auto">
                        <code class="text-xs text-emerald-400 font-mono">question,type,skill,options</code>
                    </div>
                </div>

                {{-- Data Row Examples --}}
                <div class="mb-4">
                    <div class="text-xs font-semibold text-gray-700 mb-2">Data Rows:</div>
                    <div class="bg-gray-900 rounded-lg p-3 overflow-x-auto space-y-1">
                        <code class="block text-xs text-emerald-400 font-mono break-all">"What is REST API?","mcq","API","A)Stateless|1,B)Stateful|0,C)Protocol|0"</code>
                        <code class="block text-xs text-emerald-400 font-mono break-all">"What is JSON?","mcq","Data","A)Format|1,B)Language|0,C)Database|0"</code>
                        <code class="block text-xs text-emerald-400 font-mono break-all">"HTTP method for read?","mcq","Web","A)POST|0,B)GET|1,C)PUT|0"</code>
                    </div>
                </div>

                {{-- Field Explanations --}}
                <div class="grid md:grid-cols-2 gap-4 text-sm">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <div class="font-semibold text-blue-900 mb-2">Required Fields</div>
                        <ul class="text-xs text-blue-800 space-y-1">
                            <li><span class="font-mono bg-white px-1.5 py-0.5 rounded">question</span> - Question text</li>
                            <li><span class="font-mono bg-white px-1.5 py-0.5 rounded">type</span> - Always "mcq"</li>
                            <li><span class="font-mono bg-white px-1.5 py-0.5 rounded">skill</span> - Category/topic</li>
                            <li><span class="font-mono bg-white px-1.5 py-0.5 rounded">options</span> - Answer choices</li>
                        </ul>
                    </div>

                    <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                        <div class="font-semibold text-green-900 mb-2">Options Format</div>
                        <div class="text-xs text-green-800 space-y-2">
                            <div class="bg-white rounded px-2 py-1 font-mono">A)Text|1,B)Text|0</div>
                            <ul class="space-y-1">
                                <li>• <code>|1</code> = Correct answer</li>
                                <li>• <code>|0</code> = Wrong answer</li>
                                <li>• Separate options with comma</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Quick Guide --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Quick Guide --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Quick Guide
                </h3>
                
                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-2">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">1</div>
                        <p class="text-gray-700">Prepare your CSV with required columns</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">2</div>
                        <p class="text-gray-700">Format options as: A)Text|1,B)Text|0</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">3</div>
                        <p class="text-gray-700">Each question needs at least 2 options</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 font-bold text-xs">4</div>
                        <p class="text-gray-700">Only one option should be marked correct (|1)</p>
                    </div>
                </div>

                <a href="/admin/questions/sample-csv" 
                   class="mt-4 w-full inline-flex items-center justify-center text-sm text-blue-600 hover:text-blue-700 font-medium py-2 px-4 border border-blue-300 rounded-lg hover:bg-blue-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download Sample CSV
                </a>
            </div>

            {{-- Important Notes --}}
            <div class="bg-amber-50 rounded-lg border border-amber-200 p-4">
                <h3 class="text-sm font-semibold text-amber-900 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Important Notes
                </h3>
                <ul class="text-xs text-amber-800 space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-amber-600 flex-shrink-0">•</span>
                        <span>Use double quotes for text containing commas</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-amber-600 flex-shrink-0">•</span>
                        <span>File must be UTF-8 encoded</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-amber-600 flex-shrink-0">•</span>
                        <span>No empty rows between questions</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-amber-600 flex-shrink-0">•</span>
                        <span>Maximum 100 questions per upload</span>
                    </li>
                </ul>
            </div>
            </div>
        </div>
    </div>
</div>

<script>
    const uploadForm = document.getElementById('uploadForm');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');

    function updateFileName() {
        const fileInput = document.getElementById('csv-input');
        const fileNameDiv = document.getElementById('file-name');
        
        if (fileInput.files.length > 0) {
            const fileName = fileInput.files[0].name;
            const fileSize = (fileInput.files[0].size / 1024).toFixed(2);
            fileNameDiv.textContent = `Selected: ${fileName} (${fileSize} KB)`;
            fileNameDiv.classList.remove('hidden');
        }
    }

    uploadForm.addEventListener('submit', (e) => {
        const fileInput = document.getElementById('csv-input');
        const file = fileInput.files[0];
        
        if (!file) {
            e.preventDefault();
            alert('Please select a CSV file.');
            return;
        }
        
        if (!file.name.endsWith('.csv')) {
            e.preventDefault();
            alert('Please upload a CSV file only.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert('File size must be less than 5MB.');
            return;
        }
        
        // Show loading state
        submitBtn.disabled = true;
        btnText.textContent = 'Importing...';
    });
</script>
@endsection