<?php

namespace App\Http\Controllers;

use App\Models\QualifiedList;
use App\Models\QualifiedListItem;
use App\Models\Auditionee;
use App\Models\AuditionRegistration;
use App\Models\Submission;
use App\Models\AuditionEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QualifiedListController extends Controller
{
    public function index()
    {
        $qualifiedLists = QualifiedList::with(['submittedBy', 'approvedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.qualified-lists.index', compact('qualifiedLists'));
    }

    public function create()
    {
        $qualifiedStudents = AuditionRegistration::with(['user', 'evaluations'])
            ->whereHas('evaluations', function($query) {
                $query->where('recommendation', 'approve');
            })
            ->get();

        if ($qualifiedStudents->count() == 0) {
            return redirect()->route('qualified-lists.index')
                ->with('error', 'No qualified students found. Students must have approved evaluations.');
        }

        return view('admin.qualified-lists.create', compact('qualifiedStudents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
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

            return redirect()->route('qualified-lists.show', $qualifiedList)
                ->with('success', 'Qualified list created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to create qualified list. Please try again.');
        }
    }

    public function show(QualifiedList $qualifiedList)
    {
        $qualifiedList->load(['items.auditionRegistration', 'submittedBy', 'approvedBy']);
        
        return view('admin.qualified-lists.show', compact('qualifiedList'));
    }

    public function edit(QualifiedList $qualifiedList)
    {
        if ($qualifiedList->status !== 'draft') {
            return redirect()->route('qualified-lists.show', $qualifiedList)
                ->with('error', 'Only draft lists can be edited.');
        }

        $qualifiedList->load(['items.auditionRegistration']);

        // Get all qualified students for potential addition
        $qualifiedStudents = AuditionRegistration::with(['user', 'evaluations'])
            ->whereHas('evaluations', function($query) {
                $query->where('recommendation', 'approve');
            })
            ->get();

        return view('admin.qualified-lists.edit', compact('qualifiedList', 'qualifiedStudents'));
    }

    public function update(Request $request, QualifiedList $qualifiedList)
    {
        if ($qualifiedList->status !== 'draft') {
            return redirect()->route('qualified-lists.show', $qualifiedList)
                ->with('error', 'Only draft lists can be updated.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $qualifiedList->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('qualified-lists.show', $qualifiedList)
            ->with('success', 'Qualified list updated successfully.');
    }

    public function destroy(QualifiedList $qualifiedList)
    {
        if ($qualifiedList->status !== 'draft') {
            return redirect()->route('qualified-lists.show', $qualifiedList)
                ->with('error', 'Only draft lists can be deleted.');
        }

        $qualifiedList->delete();

        return redirect()->route('qualified-lists.index')
            ->with('success', 'Qualified list deleted successfully.');
    }

    public function submit(QualifiedList $qualifiedList)
    {
        if ($qualifiedList->status !== 'draft') {
            return redirect()->back()->with('error', 'Only draft lists can be submitted.');
        }

        $qualifiedList->update([
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->route('qualified-lists.show', $qualifiedList)
            ->with('success', 'Qualified list submitted for approval successfully.');
    }

    public function exportExcel(QualifiedList $qualifiedList)
    {
        return (new \App\Exports\QualifiedListExport($qualifiedList))->download('qualified-list.xlsx');
    }

    public function exportPdf(QualifiedList $qualifiedList)
    {
        $qualifiedList->load(['items.auditionRegistration', 'submittedBy', 'approvedBy']);
        
        $pdf = \PDF::loadView('exports.qualified-list-pdf', compact('qualifiedList'));
        return $pdf->download('qualified-list.pdf');
    }
} 