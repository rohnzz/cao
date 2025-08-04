<?php

namespace App\Http\Controllers;

use App\Models\Audition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpcomingAuditionController extends Controller
{
    /**
     * Display a listing of upcoming auditions with filters
     */
    public function index(Request $request)
    {
        $query = Audition::with(['user'])
            ->where('status', '!=', 'completed')
            ->where('audition_date', '>=', now());

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('audition_date')) {
            $query->whereDate('audition_date', $request->audition_date);
        }

        if ($request->filled('venue')) {
            $query->where('venue', 'like', '%' . $request->venue . '%');
        }

        $upcomingAuditions = $query->orderBy('audition_date', 'asc')->paginate(15);

        // Get filter options for dropdowns
        $statuses = ['active', 'inactive', 'completed'];
        $venues = Audition::distinct()->pluck('venue')->filter();

        return view('superadmin.auditions.upcoming.index', compact(
            'upcomingAuditions',
            'statuses',
            'venues'
        ));
    }

    /**
     * Show the form for creating a new upcoming audition
     */
    public function create()
    {
        return view('superadmin.auditions.upcoming.create');
    }

    /**
     * Store a newly created upcoming audition
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'audition_date' => 'required|date|after:today',
            'audition_time' => 'required|date_format:H:i',
            'venue' => 'required|string|max:255',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive,completed',
        ]);

        $audition = Audition::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'audition_date' => $request->audition_date,
            'audition_time' => $request->audition_time,
            'venue' => $request->venue,
            'requirements' => $request->requirements,
            'status' => $request->status
        ]);

        return redirect()->route('upcoming-auditions.index')
            ->with('success', 'Audition event created successfully!');
    }

    /**
     * Display the specified upcoming audition
     */
    public function show(Audition $upcomingAudition)
    {
        $upcomingAudition->load(['user']);
        
        return view('superadmin.auditions.upcoming.show', compact('upcomingAudition'));
    }

    /**
     * Show the form for editing the specified upcoming audition
     */
    public function edit(Audition $upcomingAudition)
    {
        return view('superadmin.auditions.upcoming.edit', compact('upcomingAudition'));
    }

    /**
     * Update the specified upcoming audition
     */
    public function update(Request $request, Audition $upcomingAudition)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'audition_date' => 'required|date',
            'audition_time' => 'required|date_format:H:i',
            'venue' => 'required|string|max:255',
            'requirements' => 'nullable|string',
            'status' => 'required|in:active,inactive,completed',
        ]);

        $upcomingAudition->update([
            'title' => $request->title,
            'description' => $request->description,
            'audition_date' => $request->audition_date,
            'audition_time' => $request->audition_time,
            'venue' => $request->venue,
            'requirements' => $request->requirements,
            'status' => $request->status,
        ]);

        return redirect()->route('upcoming-auditions.show', $upcomingAudition)
            ->with('success', 'Audition event updated successfully!');
    }

    /**
     * Remove the specified upcoming audition
     */
    public function destroy(Audition $upcomingAudition)
    {
        $upcomingAudition->delete();

        return redirect()->route('upcoming-auditions.index')
            ->with('success', 'Audition event deleted successfully!');
    }

    /**
     * Mark audition as completed
     */
    public function markAsCompleted(Audition $upcomingAudition)
    {
        $upcomingAudition->update(['status' => 'completed']);

        return redirect()->route('upcoming-auditions.index')
            ->with('success', 'Audition event marked as completed!');
    }

    /**
     * Send reminder notification
     */
    public function sendReminder(Audition $upcomingAudition)
    {
        // Here you would implement the notification logic
        // For now, we'll just return a success message
        
        return redirect()->route('upcoming-auditions.show', $upcomingAudition)
            ->with('success', 'Event reminder sent successfully!');
    }
} 