<?php

namespace App\Http\Controllers;

use App\Models\AuditionRegistration;
use App\Models\AuditionEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AuditionFinalListController extends Controller
{
    /**
     * Display the final list dashboard
     */
    public function index()
    {
        $pendingCount = AuditionRegistration::evaluated()->count();
        $approvedCount = AuditionRegistration::approved()->count();
        $lockedCount = AuditionRegistration::locked()->count();
        $totalRegistrations = AuditionRegistration::count();

        $pendingRegistrations = AuditionRegistration::with(['user', 'evaluations'])
            ->evaluated()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $approvedRegistrations = AuditionRegistration::with(['user', 'evaluations'])
            ->approved()
            ->orderBy('overall_score', 'desc')
            ->limit(5)
            ->get();

        $lockedRegistrations = AuditionRegistration::with(['user', 'evaluations'])
            ->locked()
            ->orderBy('overall_score', 'desc')
            ->limit(5)
            ->get();

        return view('superadmin.auditions.final-list.index', compact(
            'pendingCount',
            'approvedCount',
            'lockedCount',
            'totalRegistrations',
            'pendingRegistrations',
            'approvedRegistrations',
            'lockedRegistrations'
        ));
    }

    /**
     * Review evaluations and approve/reject registrations
     */
    public function reviewEvaluations()
    {
        $registrations = AuditionRegistration::with(['user', 'evaluations.evaluator'])
            ->evaluated()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('superadmin.auditions.final-list.review', compact('registrations'));
    }

    /**
     * Approve or reject a registration
     */
    public function approveRegistration(Request $request, AuditionRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'final_notes' => 'nullable|string|max:1000'
        ]);

        $registration->update([
            'status' => $request->status,
            'final_notes' => $request->final_notes,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'overall_score' => $registration->evaluations->avg('overall_score')
        ]);

        return redirect()->back()->with('success', 'Registration ' . $request->status . ' successfully.');
    }

    /**
     * Lock the approved list
     */
    public function lockApprovedList()
    {
        $approvedRegistrations = AuditionRegistration::approved()->get();

        if ($approvedRegistrations->isEmpty()) {
            return redirect()->back()->with('error', 'No approved registrations to lock.');
        }

        AuditionRegistration::approved()->update([
            'status' => 'locked',
            'locked_by' => Auth::id(),
            'locked_at' => now()
        ]);

        return redirect()->back()->with('success', 'Approved list has been locked successfully.');
    }

    /**
     * Unlock the final list
     */
    public function unlockFinalList()
    {
        AuditionRegistration::locked()->update([
            'status' => 'approved',
            'locked_by' => null,
            'locked_at' => null
        ]);

        return redirect()->back()->with('success', 'Final list has been unlocked successfully.');
    }

    /**
     * View the final locked list
     */
    public function viewFinalList()
    {
        $registrations = AuditionRegistration::with(['user', 'evaluations.evaluator'])
            ->locked()
            ->orderBy('overall_score', 'desc')
            ->get();

        $totalApproved = $registrations->count();
        $averageScore = $registrations->avg('overall_score');

        return view('superadmin.auditions.final-list.final-list', compact('registrations', 'totalApproved', 'averageScore'));
    }

    /**
     * Display approval statistics
     */
    public function approvalStatistics()
    {
        $totalRegistrations = AuditionRegistration::count();
        $evaluatedCount = AuditionRegistration::evaluated()->count();
        $approvedCount = AuditionRegistration::approved()->count();
        $lockedCount = AuditionRegistration::locked()->count();
        $rejectedCount = AuditionRegistration::where('status', 'rejected')->count();

        // Program-wise statistics
        $programStats = AuditionRegistration::select('program', DB::raw('count(*) as total'))
            ->groupBy('program')
            ->get();

        // Status distribution
        $statusDistribution = AuditionRegistration::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('superadmin.auditions.final-list.statistics', compact(
            'totalRegistrations',
            'evaluatedCount',
            'approvedCount',
            'lockedCount',
            'rejectedCount',
            'programStats',
            'statusDistribution'
        ));
    }

    /**
     * Export final audition results
     */
    public function exportFinalResults()
    {
        $registrations = AuditionRegistration::with(['user', 'evaluations.evaluator'])
            ->whereIn('status', ['approved', 'locked'])
            ->orderBy('overall_score', 'desc')
            ->get();
    
        $pdf = Pdf::loadView('exports.audition-results-pdf', compact('registrations'));
        
        return $pdf->download('audition_final_results_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Export document submission status as PDF
     */
    public function exportDocumentStatus()
    {
        $registrations = AuditionRegistration::with(['user'])
            ->orderBy('created_at', 'desc')
            ->get();
    
        $pdf = Pdf::loadView('exports.document-submission-status-pdf', compact('registrations'));
        
        return $pdf->download('document_submission_status_' . date('Y-m-d_H-i-s') . '.pdf');
    }
} 