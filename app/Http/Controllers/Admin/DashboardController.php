<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Option;  // Add if exists
use App\Models\Resume;      // Add if exists
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;  
use App\Models\Invitation;

class DashboardController extends Controller
{
    /* ================= DASHBOARD ================= */
    public function index()
{   
$recent_users = User::where('role', 'user')
    ->leftJoin('user_assessments', 'users.id', '=', 'user_assessments.user_id')
    ->leftJoin('resumes', 'users.id', '=', 'resumes.user_id')
    ->select(
        'users.id', 
        'users.name', 
        'users.email',
        DB::raw('AVG(COALESCE(user_assessments.score, 0)) as avg_score'),  // ✅ FIXED
        DB::raw('MAX(resumes.id) as resume_path')
    )
    ->groupBy('users.id', 'users.name', 'users.email')
    ->orderByDesc('users.created_at')
    ->limit(10)
    ->get()
    ->map(function ($u) {
        $u->avg_score = number_format($u->avg_score ?? 0, 1);  // ✅ 2.5 format
        $u->status = $u->resume_path ? 'Resume OK' : 'Pending';
        return $u;
    });


    $users = User::where('role', 'user')
        ->leftJoin('user_assessments', 'users.id', '=', 'user_assessments.user_id')
        ->leftJoin('resumes', 'users.id', '=', 'resumes.user_id')
        ->select(
            'users.id', 
            'users.name', 
            'users.email',
            'users.created_at',
            'resumes.id as resume_uploaded',
            'user_assessments.id as assessment_id',
            'user_assessments.is_completed as assessment_status',
            'user_assessments.score'
        )
        ->latest()
        ->get()
        ->map(function ($u) {
            // Status logic using is_completed
            if (!$u->assessment_id) {
                $u->status_label = 'Invited';
            } elseif ($u->assessment_status == 0) {
                $u->status_label = 'In Progress';
            } else {
                $u->status_label = 'Completed';
            }
            $u->percentage = $u->score ?? 0;
            $u->question_count = 0;
            $u->resume_uploaded = !empty($u->resume_uploaded);
            
            return $u;
        });

    return view('admin.dashboard', [
        'users' => $users,
        'total_users' => User::where('role', 'user')->count(),
        'total_questions' => Question::count(),
        'completed_assessments' => DB::table('user_assessments')->where('is_completed', 1)->count(),
        'avg_score' => DB::table('user_assessments')->where('is_completed', 1)->avg('score') ?? 0,
        'recent_users' => $recent_users,
        'pending_invites' => Invitation::where('logged_in', 0)->count(),
    ]);
}


    /* ================= QUESTIONS UPLOAD FORM ================= */
public function uploadQuestions(Request $request)
{
    $request->validate([
        'csv' => 'required|file|mimes:csv,txt|max:5120',
    ]);

    $importedCount = 0;

    DB::beginTransaction();

    try {
        $handle = fopen($request->file('csv')->getRealPath(), 'r');

        if (!$handle) {
            throw new \Exception('Unable to open CSV file.');
        }

        $rowIndex = 0;

        while (($row = fgetcsv($handle, 0, ',', '"')) !== false) {

            logger('CSV raw row ' . $rowIndex . ': ' . json_encode($row));

            // Remove BOM from first column (CRITICAL)
            if ($rowIndex === 0 && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
                $rowIndex++;
                continue; // skip header
            }

            // Skip invalid rows
            if (count($row) < 3) {
                continue;
            }

            $questionText = trim($row[0]);
            $type         = strtolower(trim($row[1]));
            $skill        = trim($row[2]);
            $optionsRaw   = $row[3] ?? null;

            // Create question
            $question = Question::create([
                'question' => $questionText,
                'type'     => $type,
                'skill'    => $skill,
                'ai_rubric'=> 'Technical accuracy, completeness, clarity',
            ]);

            $importedCount++;

            // Handle MCQ options
            if ($type === 'mcq' && !empty($optionsRaw)) {

                // Normalize separators
                $optionsString = str_replace(';', ',', trim($optionsRaw));

                $options = array_filter(explode(',', $optionsString));

                $correctAnswers = [];
                $correctCount = 0;

                foreach ($options as $order => $opt) {
                    [$text, $isCorrect] = array_pad(
                        explode('|', trim($opt)),
                        2,
                        '0'
                    );

                    $isCorrect = (int) $isCorrect;
                    $correctCount += $isCorrect;

                    if ($isCorrect === 1) {
                        $correctAnswers[] = $order;
                    }

                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => preg_replace('/^[A-Z]\)\s*/', '', trim($text)),
                        'is_correct'  => $isCorrect,
                        'order'       => $order,
                    ]);
                }

                if ($correctCount !== 1) {
                    throw new \Exception(
                        "MCQ '{$questionText}' must have exactly one correct answer."
                    );
                }

                
            }

            $rowIndex++;
        }

        fclose($handle);
        DB::commit();

        return back()->with(
            'success',
            "✅ Successfully imported {$importedCount} questions."
        );

    } catch (\Throwable $e) {
        DB::rollBack();
        logger('❌ CSV Import Failed: ' . $e->getMessage());

        return back()->withErrors([
            'csv' => $e->getMessage(),
        ]);
    }
}
public function users()
{
    $users = User::where('role', 'user')
        ->with(['resumes', 'userAssessments'])
        ->latest()
        ->paginate(20);
    
    return view('admin.users', [
        'users' => $users,
        'total_users' => User::where('role', 'user')->count()
    ]);
}
public function uploadQuestionsForm()
{
    return view('admin.upload'); // <-- your Blade file
}
   /* ================= RESUME PDF DOWNLOAD ================= */
public function downloadResumePdf(User $user)
{
    $resume = Resume::where('user_id', $user->id)
        ->latest('created_at')
        ->first();
    
    if (!$resume || empty($resume->parsed_text)) {
        return back()->with('error', 'Latest resume not found');
    }
    
    // ✅ CLEAN DATA - No assumptions
    $data = [
        'name' => $user->name,
        'email' => $user->email,
        'parsed_text' => $resume->parsed_text,
        'matched_skills' => json_decode($resume->matched_skills ?? '[]', true) ?? [],
        'skill_score' => $resume->skill_score ?? 0,
        'threshold_score' => $resume->threshold_score ?? 50,
        'is_valid' => $resume->is_valid ?? 0
    ];
    
    $pdf = Pdf::loadView('admin.resume-pdf', [
        'user' => $user,
        'resume' => $data
    ]);
    
    return $pdf->download('Resume_' . str_replace(' ', '_', $user->name) . '_' . $resume->id . '.pdf');
}

    /* ================= INVITES ================= */
    // DashboardController.php - REPLACE inviteSingle & inviteBulk

public function inviteSingle(Request $request)
{
    $request->validate([
        'email' => 'required|email|max:255|unique:users,email|unique:invitations,email',
    ]);

    Invitation::create([
        'email' => $request->email,
        'name' => 'Invited User',
    ]);

    return back()->with('success', '✅ Invitation sent & tracked!');
}

public function inviteBulk(Request $request)
{
    $request->validate(['csv_file' => 'required|mimes:csv,txt|max:5120']);
    
    $rows = array_map('str_getcsv', file($request->file('csv_file')));
    $invitedCount = 0;

    foreach ($rows as $i => $row) {
        if ($i === 0 || empty($row[0])) continue;
        
        Invitation::firstOrCreate(
            ['email' => trim($row[0])],
            ['name' => 'Invited User']
        );
        $invitedCount++;
    }

    return back()->with('success', "✅ {$invitedCount} invitations tracked!");
}
public function invitations()
{
    $stats = [
        'total' => Invitation::count(),
        'pending' => Invitation::where('logged_in', 0)->count(),
        'accepted' => Invitation::where('logged_in', 1)->count(),
        'expired' => 0, // Add expired logic later
    ];

    $invitations = Invitation::latest()
        ->select('id', 'email', 'name', 'invited_at', 'login_at', 'logged_in', 'created_at')
        ->paginate(10);

    // Map for view compatibility
    $invitations->getCollection()->transform(function ($invitation) {
        $invitation->status = $invitation->logged_in ? 'accepted' : 'pending';
        $invitation->accepted_at = $invitation->login_at;
        return $invitation;
    });

    return view('admin.invitations', compact('stats', 'invitations'));
}
public function downloadInvitationSample()
{
    $csv = "email\ncandidate1@example.com\ncandidate2@example.com\n";
    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="invitation-sample.csv"');
}
public function downloadSampleCsv()
{
    $csv = "question,type,skill,options\n";
    $csv .= "What is REST API?,mcq,API,\"A)Stateless|1,B)Stateful|0,C)Both|0,D)None|0\"\n";
    $csv .= "Write fizzbuzz 1-10,code,Coding,\n";
    $csv .= "What is SQL injection?,short_answer,Security,\n";

    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="sample-questions.csv"');
}

    /* ================= REPORTS ================= */
    public function exportCsv()
    {
        $users = User::whereHas('assessments', function($q) {
            $q->where('status', 'completed');
        })->with('assessments')->get();

        return new StreamedResponse(function() use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Score', 'Status', 'Completed At']);
            
            foreach ($users as $user) {
                $assessment = $user->assessments->first();
                fputcsv($handle, [
                    $user->name,
                    $user->email,
                    $assessment->percentage ?? 'N/A',
                    $assessment->status ?? 'N/A',
                    $assessment->updated_at ?? 'N/A'
                ]);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="assessment-reports.csv"'
        ]);
    }

    public function downloadResume(User $user)
    {
        // Adjust to your resume storage logic
        $resume = Resume::where('user_id', $user->id)->first();
        
        if (!$resume || !Storage::exists($resume->file_path)) {
            return back()->with('error', 'Resume not found');
        }

        return Storage::download($resume->file_path, 'Resume_' . str_replace(' ', '_', $user->name) . '.pdf');
    }
}
