<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditionRegistration;
use App\Models\AuditionEvaluation;
use App\Models\Auditionee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditioneeEvaluationController extends Controller
{
    /**
     * Show the evaluation form for a specific auditionee
     */
    public function evaluate(AuditionRegistration $auditionee)
    {
        // Check if already evaluated by current admin
        $existingEvaluation = $auditionee->evaluations()
            ->where('evaluator_id', Auth::id())
            ->first();

        if ($existingEvaluation) {
            return redirect()->route('admin.auditionees.evaluations.edit', $existingEvaluation);
        }

        return view('admin.auditionees.evaluations.create', compact('auditionee'));
    }

    /**
     * Store a new evaluation
     */
    public function store(Request $request, AuditionRegistration $auditionee)

    {
        $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'performance_score' => 'required|integer|min:1|max:10',
            'attitude_score' => 'required|integer|min:1|max:10',
            'technical_feedback' => 'nullable|string|max:1000',
            'performance_feedback' => 'nullable|string|max:1000',
            'attitude_feedback' => 'nullable|string|max:1000',
            'overall_feedback' => 'nullable|string|max:1000',
            'recommendation' => 'required|in:approve,reject,pending_approval',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        // Check if admin already evaluated this auditionee
        $existingEvaluation = $auditionee->evaluations()
            ->where('evaluator_id', Auth::id())
            ->first();

        if ($existingEvaluation) {
            return redirect()->route('admin.auditionees.evaluations.edit', $existingEvaluation)
                ->with('error', 'You have already evaluated this auditionee. You can edit your evaluation instead.');
        }

        $evaluation = AuditionEvaluation::create([
            'audition_registration_id' => $auditionee->id,
            'evaluator_id' => Auth::id(),
            'technical_score' => $request->technical_score,
            'performance_score' => $request->performance_score,
            'attitude_score' => $request->attitude_score,
            'technical_feedback' => $request->technical_feedback,
            'performance_feedback' => $request->performance_feedback,
            'attitude_feedback' => $request->attitude_feedback,
            'overall_feedback' => $request->overall_feedback,
            'recommendation' => $request->recommendation,
        ]);

        // Update auditionee status based on explicit status field
        $auditionee->update(['status' => $request->status]);

        return redirect()->route('admin.auditionees.index')
            ->with('success', 'Evaluation submitted successfully! The superadmin will review your evaluation.');
    }

    /**
     * Show the form for editing an existing evaluation
     */
    public function edit(AuditionEvaluation $evaluation)
    {
        // Ensure only the evaluator can edit their evaluation
        if ($evaluation->evaluator_id !== Auth::id()) {
            return redirect()->route('admin.auditionees.index')
                ->with('error', 'You can only edit your own evaluations.');
        }

        $auditionee = $evaluation->auditionRegistration;
        return view('admin.auditionees.evaluations.edit', compact('evaluation', 'auditionee'));
    }

    /**
     * Update an existing evaluation
     */
    public function update(Request $request, AuditionEvaluation $evaluation)
    {
        // Ensure only the evaluator can update their evaluation
        if ($evaluation->evaluator_id !== Auth::id()) {
            return redirect()->route('admin.auditionees.index')
                ->with('error', 'You can only update your own evaluations.');
        }

        $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'performance_score' => 'required|integer|min:1|max:10',
            'attitude_score' => 'required|integer|min:1|max:10',
            'technical_feedback' => 'nullable|string|max:1000',
            'performance_feedback' => 'nullable|string|max:1000',
            'attitude_feedback' => 'nullable|string|max:1000',
            'overall_feedback' => 'nullable|string|max:1000',
            'recommendation' => 'required|in:approve,reject,pending_approval',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $evaluation->update($request->all());

        // Update auditionee status based on explicit status field
        $evaluation->auditionRegistration->update(['status' => $request->status]);

        return redirect()->route('admin.auditionees.index')
            ->with('success', 'Evaluation updated successfully!');
    }

    /**
     * Display the specified evaluation
     */
    public function show(AuditionEvaluation $evaluation)
    {
        $auditionee = $evaluation->auditionRegistration;
        return view('admin.auditionees.evaluations.show', compact('evaluation', 'auditionee'));
    }

    /**
     * Display all evaluations for the current admin
     */
    public function index()
    {
        // Debug: Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access evaluations.');
        }
        
        // Debug: Check user role
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Access denied. Admin role required.');
        }
        
        $evaluations = AuditionEvaluation::with(['auditionRegistration', 'evaluator'])
            ->where('evaluator_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.auditionees.evaluations.index', compact('evaluations'));
    }

    /**
     * Get evaluation statistics for the current admin
     */
    public function statistics()
    {
        $adminEvaluations = AuditionEvaluation::where('evaluator_id', Auth::id());
        
        $stats = [
            'total_evaluations' => $adminEvaluations->count(),
            'approved_count' => $adminEvaluations->where('recommendation', 'approve')->count(),
            'rejected_count' => $adminEvaluations->where('recommendation', 'reject')->count(),
            'pending_approval_count' => $adminEvaluations->where('recommendation', 'pending_approval')->count(),
            'average_technical' => $adminEvaluations->avg('technical_score'),
            'average_performance' => $adminEvaluations->avg('performance_score'),
            'average_attitude' => $adminEvaluations->avg('attitude_score'),
            'average_overall' => $adminEvaluations->avg('overall_score'),
        ];

        return view('admin.auditionees.evaluations.statistics', compact('stats'));
    }


}
