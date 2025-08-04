<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditionRegistration;
use Illuminate\Http\Request;

class AuditioneeController extends Controller
{
    /**
     * Display a listing of audition registrations
     */
    public function index()
{
        $auditionees = AuditionRegistration::with('user')
            ->orderByDesc('created_at')
        ->paginate(10);

    return view('admin.auditionees.index', compact('auditionees'));
}

    /**
     * Show the form for creating a new audition registration
     */
    public function create()
    {
        return view('admin.auditionees.create');
    }

    /**
     * Store a newly created audition registration
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'program' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'institute' => 'nullable|string|max:255',
            'audition_details' => 'nullable|string',
            'previous_experience' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Create user first
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password123'), // Default password
            'role' => 'student',
        ]);

        // Create audition registration
        $registration = AuditionRegistration::create([
            'user_id' => $user->id,
            'program' => $request->program,
            'year_level' => $request->year_level,
            'institute' => $request->institute,
            'gender' => $request->gender,
            'contact_number' => $request->phone,
            'audition_details' => $request->audition_details,
            'previous_experience' => $request->previous_experience,
            'final_notes' => $request->notes,
            'document_status' => 'pending',
            'status' => 'pending'
        ]);

        return redirect()->route('admin.auditionees.index')
            ->with('success', 'Auditionee record created successfully!');
    }

    /**
     * Display the specified audition registration
     */
    public function show(AuditionRegistration $auditionee)
    {
        $auditionee->load('user');
        return view('admin.auditionees.show', compact('auditionee'));
    }

    /**
     * Show the form for editing the specified audition registration
     */
    public function edit(AuditionRegistration $auditionee)
    {
        $auditionee->load('user');
        return view('admin.auditionees.edit', compact('auditionee'));
    }

    /**
     * Update the specified audition registration
     */
    public function update(Request $request, AuditionRegistration $auditionee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $auditionee->user_id,
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'program' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'institute' => 'nullable|string|max:255',
            'audition_details' => 'nullable|string',
            'previous_experience' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Update user
        $auditionee->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update audition registration
        $auditionee->update([
            'program' => $request->program,
            'year_level' => $request->year_level,
            'institute' => $request->institute,
            'gender' => $request->gender,
            'contact_number' => $request->phone,
            'audition_details' => $request->audition_details,
            'previous_experience' => $request->previous_experience,
            'final_notes' => $request->notes,
        ]);

        return redirect()->route('admin.auditionees.index')
            ->with('success', 'Auditionee record updated successfully!');
    }

    /**
     * Remove the specified audition registration
     */
    public function destroy(AuditionRegistration $auditionee)
    {
        // Delete the user as well
        $user = $auditionee->user;
        $auditionee->delete();
        $user->delete();

        return redirect()->route('admin.auditionees.index')
            ->with('success', 'Auditionee record deleted successfully!');
    }
}
