<?php

namespace App\Http\Controllers;

use App\Models\AuditionRegistration;
use App\Models\Auditionee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditionRegistrationController extends Controller
{
    /**
     * Display a listing of audition registrations with filters
     */
    public function index(Request $request)
{
    $query = \App\Models\AuditionRegistration::with(['user', 'evaluations']);

    // Apply filters
    if ($request->filled('program')) {
        $query->where('program', $request->program);
    }

    if ($request->filled('year_level')) {
        $query->where('year_level', $request->year_level);
    }

    if ($request->filled('institute')) {
        $query->where('institute', $request->institute);
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $auditionees = $query->orderBy('created_at', 'desc')->paginate(15);

    return view('superadmin.auditions.registrations.index', compact('auditionees'));
}


    /**
     * Show the form for creating a new audition registration
     */
    public function create()
    {
        return view('superadmin.auditions.registrations.create');
    }

    /**
     * Store a newly created audition registration
     */
    public function store(Request $request)
    {
        $request->validate([
            'program' => 'required|string|max:255',
            'club' => 'nullable|string|max:255',
            'year_level' => 'required|string|max:255',
            'institute' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'contact_number' => 'required|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',
            'audition_details' => 'nullable|string',
            'previous_experience' => 'nullable|string',
        ]);

        $registration = AuditionRegistration::create([
            'user_id' => Auth::id(),
            'program' => $request->program,
            'club' => $request->club,
            'year_level' => $request->year_level,
            'institute' => $request->institute,
            'gender' => $request->gender,
            'contact_number' => $request->contact_number,
            'emergency_contact' => $request->emergency_contact,
            'audition_details' => $request->audition_details,
            'previous_experience' => $request->previous_experience,
            'document_status' => 'pending',
            'status' => 'pending'
        ]);

        return redirect()->route('audition-registrations.index')
            ->with('success', 'Audition registration submitted successfully!');
    }

    /**
     * Display the specified audition registration
     */
    public function show(AuditionRegistration $auditionRegistration)
    {
        $auditionRegistration->load(['user', 'evaluations.evaluator']);
        
        // Debug: Log the data being passed to the view
        \Log::info('Show audition registration data:', [
            'id' => $auditionRegistration->id,
            'user_id' => $auditionRegistration->user_id,
            'has_user' => $auditionRegistration->user ? 'yes' : 'no',
            'user_name' => $auditionRegistration->user ? $auditionRegistration->user->name : 'null'
        ]);
        
        return view('superadmin.auditions.registrations.show', compact('auditionRegistration'));
    }

    /**
     * Show the form for editing the specified audition registration
     */
    public function edit(AuditionRegistration $auditionRegistration)
    {
        return view('superadmin.auditions.registrations.edit', compact('auditionRegistration'));
    }

    /**
     * Update the specified audition registration
     */
    public function update(Request $request, AuditionRegistration $auditionRegistration)
    {
        $request->validate([
            'program' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'institute' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'contact_number' => 'required|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',
            'audition_details' => 'nullable|string',
            'previous_experience' => 'nullable|string',
            'document_status' => 'required|in:pending,submitted,approved,rejected',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $auditionRegistration->update($request->all());

        return redirect()->route('audition-registrations.index')
            ->with('success', 'Audition registration updated successfully!');
    }

    /**
     * Remove the specified audition registration
     */
    public function destroy(AuditionRegistration $auditionRegistration)
    {
        $auditionRegistration->delete();

        return redirect()->route('audition-registrations.index')
            ->with('success', 'Audition registration deleted successfully!');
    }

    /**
     * Sync all audition registration data to ensure consistency
     */
    public function syncData()
    {
        $registrations = AuditionRegistration::with(['user', 'evaluations'])->get();
        $syncedCount = 0;
        $errorCount = 0;

        foreach ($registrations as $registration) {
            try {
                $registration->syncData();
                $syncedCount++;
            } catch (\Exception $e) {
                $errorCount++;
                \Log::error('Failed to sync registration ' . $registration->id . ': ' . $e->getMessage());
            }
        }

        $message = "Successfully synced {$syncedCount} audition registration records!";
        if ($errorCount > 0) {
            $message .= " Failed to sync {$errorCount} records. Check logs for details.";
        }

        return redirect()->route('audition-registrations.index')
            ->with('success', $message);
    }

    /**
     * Export audition registrations data
     */
    public function export(Request $request)
    {
        $query = AuditionRegistration::with(['user', 'evaluations']);

        // Apply the same filters as index
        if ($request->filled('program')) {
            $query->byProgram($request->program);
        }

        if ($request->filled('year_level')) {
            $query->byYearLevel($request->year_level);
        }

        if ($request->filled('institute')) {
            $query->byInstitute($request->institute);
        }

        if ($request->filled('gender')) {
            $query->byGender($request->gender);
        }

        if ($request->filled('document_status')) {
            $query->byDocumentStatus($request->document_status);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $registrations = $query->orderBy('created_at', 'desc')->get();

        $filename = 'audition_registrations_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($registrations) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'No.',
                'Name',
                'Email',
                'Program',
                'Year Level',
                'Institute',
                'Gender',
                'Contact Number',
                'Emergency Contact',
                'Document Status',
                'Auditionee Status',
                'Evaluation Count',
                'Average Score',
                'Created Date',
                'Updated Date'
            ]);

            $rowNumber = 1;
            foreach ($registrations as $registration) {
                fputcsv($file, [
                    $rowNumber++,
                    $registration->user->name ?? 'N/A',
                    $registration->user->email ?? 'N/A',
                    $registration->program,
                    $registration->year_level,
                    $registration->institute ?? 'N/A',
                    ucfirst($registration->gender),
                    $registration->contact_number,
                    $registration->emergency_contact ?? 'N/A',
                    ucfirst($registration->document_status),
                    ucfirst($registration->status),
                    $registration->evaluations->count(),
                    $registration->average_score ?? 'N/A',
                    $registration->created_at->format('M d, Y'),
                    $registration->updated_at->format('M d, Y')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk update status for multiple registrations
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'registration_ids' => 'required|array',
            'registration_ids.*' => 'exists:audition_registrations,id',
            'status' => 'required|in:pending,approved,rejected',
            'document_status' => 'required|in:pending,submitted,approved,rejected',
        ]);

        $updatedCount = 0;
        $registrations = AuditionRegistration::whereIn('id', $request->registration_ids)->get();

        foreach ($registrations as $registration) {
            try {
                $registration->update([
                    'status' => $request->status,
                    'document_status' => $request->document_status,
                ]);
                $updatedCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to update registration ' . $registration->id . ': ' . $e->getMessage());
            }
        }

        return redirect()->route('audition-registrations.index')
            ->with('success', "Successfully updated {$updatedCount} audition registration records!");
    }

    /**
     * Get registration statistics for dashboard
     */
    public function getStatistics()
    {
        $stats = [
            'total' => AuditionRegistration::count(),
            'pending' => AuditionRegistration::where('status', 'pending')->count(),

            'approved' => AuditionRegistration::where('status', 'approved')->count(),
            'rejected' => AuditionRegistration::where('status', 'rejected')->count(),
            'pending_documents' => AuditionRegistration::where('document_status', 'pending')->count(),
            'submitted_documents' => AuditionRegistration::where('document_status', 'submitted')->count(),
            'approved_documents' => AuditionRegistration::where('document_status', 'approved')->count(),
            'rejected_documents' => AuditionRegistration::where('document_status', 'rejected')->count(),
        ];

        return response()->json($stats);
    }
} 