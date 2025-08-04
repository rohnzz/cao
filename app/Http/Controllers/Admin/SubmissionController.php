<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Display a listing of submissions with filters
     */
    public function index(Request $request)
    {
        $query = Submission::with('evaluator');

        // Apply filters
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('program')) {
            $query->byProgram($request->program);
        }

        if ($request->filled('submission_type')) {
            $query->bySubmissionType($request->submission_type);
        }

        if ($request->filled('year_level')) {
            $query->byYearLevel($request->year_level);
        }

        if ($request->filled('is_late')) {
            $query->late();
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('student_email', 'like', "%{$search}%");
            });
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get filter options
        $statuses = ['pending', 'reviewed', 'approved', 'rejected'];
        $programs = Submission::distinct()->pluck('club')->filter();
        $submissionTypes = Submission::distinct()->pluck('submission_type')->filter();
        $yearLevels = Submission::distinct()->pluck('year_level')->filter();

        return view('admin.submissions.index', compact(
            'submissions',
            'statuses',
            'programs',
            'submissionTypes',
            'yearLevels'
        ));
    }



    /**
     * Display the specified submission
     */
    public function show(Submission $submission)
    {
        return view('admin.submissions.show', compact('submission'));
    }



    /**
     * Score and evaluate a submission
     */
    public function evaluate(Request $request, Submission $submission)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'required|string',
            'evaluator_notes' => 'nullable|string',
            'status' => 'required|in:approved,rejected',
        ]);

        $submission->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
            'evaluator_notes' => $request->evaluator_notes,
            'status' => $request->status,
            'evaluator_id' => Auth::id(),
        ]);

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Submission evaluated successfully!');
    }

    /**
     * Submit evaluation results to Superadmin
     */
    public function submitToSuperadmin(Submission $submission)
    {
        if ($submission->status === 'pending') {
            return redirect()->back()->with('error', 'Submission must be evaluated before submitting to Superadmin.');
        }

        $submission->update([
            'notified_superadmin' => true,
        ]);

        // Here you would implement the actual notification logic
        // For now, we'll just update the flag

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Evaluation results submitted to Superadmin!');
    }

    /**
     * Notify student about submission status
     */
    public function notifyStudent(Submission $submission)
    {
        $submission->update([
            'notified_student' => true,
        ]);

        // Here you would implement the actual notification logic
        // For now, we'll just update the flag

        return redirect()->route('admin.submissions.show', $submission)
            ->with('success', 'Student notification sent!');
    }

    /**
     * Send alerts for missing or updated documents
     */
    public function sendAlerts()
    {
        $lateSubmissions = Submission::late()->where('notified_student', false)->get();
        $pendingSubmissions = Submission::pending()->get();

        foreach ($lateSubmissions as $submission) {
            $submission->update(['notified_student' => true]);
        }

        // Here you would implement the actual alert logic
        // For now, we'll just update the flags

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Alerts sent for missing and updated documents!');
    }

    /**
     * Download submission file
     */
    public function download(Submission $submission)
    {
        if (!$submission->file_path) {
            return redirect()->back()->with('error', 'No file available for download.');
        }

        return Storage::disk('public')->download($submission->file_path);
    }
}
