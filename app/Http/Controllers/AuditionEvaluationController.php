<?php

namespace App\Http\Controllers;

use App\Models\Auditionee;
use App\Models\AuditionEvaluation;
use App\Models\AuditionRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditionEvaluationController extends Controller
{
    /**
     * Display a listing of evaluations
     */
    public function index(Request $request)
    {
        $query = AuditionEvaluation::with(['auditionRegistration.user', 'evaluator']);

        if ($request->filled('recommendation')) {
            $query->where('recommendation', $request->recommendation);
        }

        if ($request->filled('status')) {
            $query->whereHas('auditionRegistration', function($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        if ($request->filled('program')) {
            $query->whereHas('auditionRegistration', function($q) use ($request) {
                $q->where('program', $request->program);
            });
        }

        $evaluations = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('superadmin.auditions.evaluations.index', compact('evaluations'));
    }

    /**
     * Show the form for creating a new evaluation
     */
    public function create(AuditionRegistration $auditionRegistration)
    {
        return view('superadmin.auditions.evaluations.create', compact('auditionRegistration'));
    }

    /**
     * Store a newly created evaluation
     */
    public function store(Request $request, AuditionRegistration $auditionRegistration)
    {
        $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'performance_score' => 'required|integer|min:1|max:10',
            'attitude_score' => 'required|integer|min:1|max:10',
            'technical_feedback' => 'nullable|string',
            'performance_feedback' => 'nullable|string',
            'attitude_feedback' => 'nullable|string',
            'overall_feedback' => 'nullable|string',
            'recommendation' => 'required|in:approve,reject,pending_approval',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $evaluation = AuditionEvaluation::create([
            'audition_registration_id' => $auditionRegistration->id,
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

        // Update audition registration status based on explicit status field
        $auditionRegistration->update(['status' => $request->status]);

        return redirect()->route('audition-registrations.show', $auditionRegistration->id)
            ->with('success', 'Evaluation submitted successfully!');
    }

    /**
     * Display the specified evaluation
     */
    public function show(AuditionEvaluation $evaluation)
    {
        $evaluation->load(['auditionRegistration.user', 'evaluator']);
        
        // Debug: Check if auditionRegistration is loaded
        if (!$evaluation->auditionRegistration) {
            \Log::error('AuditionRegistration not found for evaluation ID: ' . $evaluation->id . ', audition_registration_id: ' . $evaluation->audition_registration_id);
        }
        
        return view('superadmin.auditions.evaluations.show', compact('evaluation'));
    }

    /**
     * Show the form for editing the specified evaluation
     */
    public function edit(AuditionEvaluation $evaluation)
    {
        $auditionRegistration = $evaluation->auditionRegistration;
        return view('superadmin.auditions.evaluations.edit', compact('evaluation', 'auditionRegistration'));
    }

    /**
     * Update the specified evaluation
     */
    public function update(Request $request, AuditionEvaluation $evaluation)
    {
        $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'performance_score' => 'required|integer|min:1|max:10',
            'attitude_score' => 'required|integer|min:1|max:10',
            'technical_feedback' => 'nullable|string',
            'performance_feedback' => 'nullable|string',
            'attitude_feedback' => 'nullable|string',
            'overall_feedback' => 'nullable|string',
            'recommendation' => 'required|in:approve,reject,pending_approval',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $evaluation->update($request->all());

        // Update audition registration status based on explicit status field
        $evaluation->auditionRegistration->update(['status' => $request->status]);

        return redirect()->route('audition-registrations.show', $evaluation->auditionRegistration->id)
            ->with('success', 'Evaluation updated successfully!');
    }

    /**
     * Remove the specified evaluation
     */
    public function destroy(AuditionEvaluation $evaluation)
    {
        $auditionRegistration = $evaluation->auditionRegistration;
        $evaluation->delete();

        return redirect()->route('audition-registrations.show', $auditionRegistration->id)
            ->with('success', 'Evaluation deleted successfully!');
    }

    /**
     * Show evaluation form for a specific audition registration
     */
    public function evaluate(AuditionRegistration $auditionRegistration)
    {
        // Check if already evaluated by current user
        $existingEvaluation = AuditionEvaluation::where('audition_registration_id', $auditionRegistration->id)
            ->where('evaluator_id', Auth::id())
            ->first();

        if ($existingEvaluation) {
            return redirect()->route('audition-evaluations.edit', $existingEvaluation);
        }

        return view('superadmin.auditions.evaluations.create', compact('auditionRegistration'));
    }

    /**
     * Get evaluation statistics
     */
    public function statistics()
    {
        $totalRegistrations = AuditionRegistration::count();
        $pendingRegistrations = AuditionRegistration::where('status', 'pending')->count();
        $approvedRegistrations = AuditionRegistration::where('status', 'approved')->count();
        $rejectedRegistrations = AuditionRegistration::where('status', 'rejected')->count();

        $averageScores = AuditionEvaluation::selectRaw('
            AVG(technical_score) as avg_technical,
            AVG(performance_score) as avg_performance,
            AVG(attitude_score) as avg_attitude,
            AVG(overall_score) as avg_overall
        ')->first();

        return view('superadmin.auditions.evaluations.statistics', compact(
            'totalRegistrations',
            'pendingRegistrations',
            'approvedRegistrations',
            'rejectedRegistrations',
            'averageScores'
        ));
    }
} 