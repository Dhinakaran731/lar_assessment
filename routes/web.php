<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ResumeController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController;
use App\Imports\QuestionsImport;

/*
|--------------------------------------------------------------------------
| Login Route
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    if (!auth()->check()) {
        return view('auth.login');
    }

    return auth()->user()->role === 'super_admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('resume.upload');
})->name('login');

/*
|--------------------------------------------------------------------------
| Google OAuth Routes
|--------------------------------------------------------------------------
*/
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes - PRODUCTION PORTAL FLOW
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'nocache'])->group(function () {
    // Resume flow (ALWAYS accessible)
    Route::get('/resume-upload', [ResumeController::class, 'index'])->name('resume.upload');
    Route::post('/resume-upload', [ResumeController::class, 'store'])->name('resume.upload.store');
    Route::get('/resume/status/{resume}', [ResumeController::class, 'status'])->name('resume.status');
    
    // Dashboard redirect
    Route::get('/', fn() => redirect('/assessment/start'))->name('dashboard');
    
    // 🎯 ASSESSMENT WITH BACK BUTTON PROTECTION
        Route::get('/assessment/instructions', [AssessmentController::class, 'instructions'])->name('assessment.instructions');
        Route::get('/assessment/start', [AssessmentController::class, 'start'])->name('assessment.start');
        Route::post('/assessment/save', [AssessmentController::class, 'save'])->name('assessment.save');
        Route::get('/assessment/results/{userAssessment}', [AssessmentController::class, 'results'])->name('assessment.results');
        Route::post('/assessment/log-violation', [AssessmentController::class, 'logViolation']);
        Route::get('/assessment/{id}/download-report', [AssessmentController::class, 'downloadReport'])
        ->name('assessment.download-report');
        

});
/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Protected)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'nocache'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::view('/users', 'admin.users')->name('users.index');
        
        // QUESTIONS
        Route::get('/questions/upload', [DashboardController::class, 'uploadQuestionsForm'])->name('questions.upload.form');
        Route::post('/questions/upload', [DashboardController::class, 'uploadQuestions'])->name('questions.upload');
        Route::get('/questions/sample-csv', [DashboardController::class, 'downloadSampleCsv'])->name('questions.sample');
  

        // INVITATIONS - FIXED!
        Route::view('/invitations', 'admin.invitations')->name('invitations.index');
        Route::post('/invitations/single', [DashboardController::class, 'inviteSingle'])->name('invitations.single');
        Route::post('/invitations/bulk', [DashboardController::class, 'inviteBulk'])->name('invitations.bulk');
        Route::post('/invitations/send-single', [DashboardController::class, 'inviteSingle'])->name('invitations.send-single');
        Route::get('/invitations', [DashboardController::class, 'invitations'])->name('admin.invitations.index');
        Route::get('/invitations/sample', [DashboardController::class, 'downloadInvitationSample'])->name('invitations.sample');

        Route::get('/users', [DashboardController::class, 'users'])->name('users');
        Route::get('/users/{user}/resume/pdf', [DashboardController::class, 'downloadResumePdf'])->name('resume.pdf');
        Route::get('/users/{user}/assessments', [DashboardController::class, 'userAssessments'])->name('user.assessments');
});


/*
|--------------------------------------------------------------------------
| Logout Route
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    
    return redirect()->route('login')
        ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT')
        ->header('Clear-Site-Data', 'cache, cookies, storage');
})->name('logout');
