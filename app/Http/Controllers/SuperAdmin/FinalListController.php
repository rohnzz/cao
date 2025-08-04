<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\QualifiedList;
use App\Models\QualifiedListItem;
use App\Models\AuditionRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinalListController extends Controller
{
    public function index()
    {
        // Check if user is logged in and is a superadmin
        if (!Auth::check() || Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized. Only superadmins can access this page.');
        }

        $finalLists = QualifiedList::with(['submittedBy', 'approvedBy'])
            ->whereIn('status', ['pending', 'approved', 'rejected'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('superadmin.auditions.final-lists.index', compact('finalLists'));
    }

    public function create()
    {
        // Check if user is logged in and is a superadmin
        if (!Auth::check() || Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized. Only superadmins can access this page.');
        }

        $qualifiedStudents = AuditionRegistration::with(['user', 'evaluations'])
            ->whereHas('evaluations', function($query) {
                $query->where('recommendation', 'approve');
            })
            ->get();

        if ($qualifiedStudents->count() == 0) {
            return redirect()->route('superadmin.auditions.final-lists.index')
                ->with('error', 'No qualified students found. Students must have approved evaluations.');
        }

        return view('superadmin.auditions.final-lists.create', compact('qualifiedStudents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'list_date' => 'nullable|date',
            'description' => 'nullable|string',
            'selected_students' => 'required|array|min:1',
            'selected_students.*' => 'exists:audition_registrations,id',
            'notes' => 'nullable|array',
            'notes.*' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            $qualifiedList = QualifiedList::create([
                'name' => $request->name,
                'list_date' => $request->list_date,
                'description' => $request->description,
                'status' => 'draft',
                'submitted_by' => Auth::id(),
            ]);

            foreach ($request->selected_students as $studentId) {
                QualifiedListItem::create([
                    'qualified_list_id' => $qualifiedList->id,
                    'audition_registration_id' => $studentId,
                    'notes' => $request->notes[$studentId] ?? null,
                ]);
            }

            DB::commit();

            return redirect()->route('superadmin.auditions.final-lists.show', $qualifiedList)
                ->with('success', 'Final list created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create final list. Please try again.');
        }
    }

    public function show(QualifiedList $finalList)
    {
        // Check if user is logged in and is a superadmin
        if (!Auth::check() || Auth::user()->role !== 'superadmin') {
            abort(403, 'Unauthorized. Only superadmins can access this page.');
        }

        $finalList->load(['items.auditionRegistration.user', 'submittedBy', 'approvedBy']);
        
        return view('superadmin.auditions.final-lists.show', compact('finalList'));
    }

    public function edit(QualifiedList $finalList)
    {
        if ($finalList->status !== 'draft') {
            return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
                ->with('error', 'Only draft lists can be edited.');
        }

        $finalList->load(['items.auditionRegistration']);

        // Get all qualified students for potential addition
        $qualifiedStudents = AuditionRegistration::with(['user', 'evaluations'])
            ->whereHas('evaluations', function($query) {
                $query->where('recommendation', 'approve');
            })
            ->get();

        return view('superadmin.auditions.final-lists.edit', compact('finalList', 'qualifiedStudents'));
    }

    public function update(Request $request, QualifiedList $finalList)
    {
        if ($finalList->status !== 'draft') {
            return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
                ->with('error', 'Only draft lists can be updated.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'list_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $finalList->update([
            'name' => $request->name,
            'list_date' => $request->list_date,
            'description' => $request->description,
        ]);

        return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
            ->with('success', 'Final list updated successfully.');
    }

    public function destroy(QualifiedList $finalList)
    {
        if ($finalList->status !== 'draft') {
            return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
                ->with('error', 'Only draft lists can be deleted.');
        }

        $finalList->delete();

        return redirect()->route('superadmin.auditions.final-lists.index')
            ->with('success', 'Final list deleted successfully.');
    }

    public function approve(Request $request, QualifiedList $finalList)
    {
        if ($finalList->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending lists can be approved.');
        }

        $finalList->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
            ->with('success', 'Final list approved successfully.');
    }

    public function reject(Request $request, QualifiedList $finalList)
    {
        if ($finalList->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending lists can be rejected.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $finalList->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('superadmin.auditions.final-lists.show', $finalList)
            ->with('success', 'Final list rejected successfully.');
    }

    public function exportPdf(QualifiedList $finalList)
    {
        $finalList->load(['items.auditionRegistration.user', 'submittedBy', 'approvedBy']);
        
        $pdf = \PDF::loadView('exports.final-list-pdf', compact('finalList'));
        return $pdf->download('final-list-' . $finalList->id . '.pdf');
    }
} 