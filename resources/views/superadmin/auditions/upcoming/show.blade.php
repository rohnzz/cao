@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Audition Event Details</h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('upcoming-auditions.index') }}" class="btn btn-secondary me-2">Back to List</a>
                    <a href="{{ route('upcoming-auditions.edit', $upcomingAudition) }}" class="btn btn-warning me-2">Edit</a>
                    <form action="{{ route('upcoming-auditions.destroy', $upcomingAudition) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
                    </form>
                </div>

                <!-- Event Information -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Event Information</h6>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Title:</label>
                            <p class="text-sm">{{ $upcomingAudition->title ?? 'Untitled Event' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Description:</label>
                            <p class="text-sm">{{ $upcomingAudition->description ?? 'No description available' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Created By:</label>
                            <p class="text-sm">{{ $upcomingAudition->user->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Event Status</h6>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Status:</label>
                            @php
                                $statusClass = match($upcomingAudition->status) {
                                    'active' => 'bg-gradient-success',
                                    'inactive' => 'bg-gradient-warning',
                                    'completed' => 'bg-gradient-secondary',
                                    default => 'bg-gradient-secondary'
                                };
                            @endphp
                            <span class="badge badge-sm {{ $statusClass }}">
                                {{ ucfirst($upcomingAudition->status) }}
                            </span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Created Date:</label>
                            <p class="text-sm">{{ $upcomingAudition->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Last Updated:</label>
                            <p class="text-sm">{{ $upcomingAudition->updated_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Event Schedule -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Event Schedule</h6>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Date:</label>
                            <p class="text-sm">{{ $upcomingAudition->audition_date ? $upcomingAudition->audition_date->format('M d, Y') : 'Not set' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Time:</label>
                            <p class="text-sm">{{ $upcomingAudition->audition_time ? $upcomingAudition->audition_time : 'Not set' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Venue:</label>
                            <p class="text-sm">{{ $upcomingAudition->venue ?? 'TBD' }}</p>
                        </div>
                        @if($upcomingAudition->requirements)
                            <div class="mb-3">
                                <label class="form-label text-sm font-weight-bold">Requirements:</label>
                                <p class="text-sm">{{ $upcomingAudition->requirements }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Event Details</h6>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Type:</label>
                            <p class="text-sm">Audition Event</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Event Duration:</label>
                            <p class="text-sm">To be determined</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Expected Participants:</label>
                            <p class="text-sm">Open to all qualified students</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                @if($upcomingAudition->description || $upcomingAudition->requirements)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Additional Information</h6>
                        @if($upcomingAudition->description)
                            <div class="mb-3">
                                <label class="form-label text-sm font-weight-bold">Event Description:</label>
                                <p class="text-sm">{{ $upcomingAudition->description }}</p>
                            </div>
                        @endif
                        @if($upcomingAudition->requirements)
                            <div class="mb-3">
                                <label class="form-label text-sm font-weight-bold">Event Requirements:</label>
                                <p class="text-sm">{{ $upcomingAudition->requirements }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Event Participants -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Event Participants</h6>
                        <div class="alert alert-info">
                            <i class="material-icons">info</i>
                            <strong>Note:</strong> Participant information will be available once students register for this event.
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-secondary">No participants registered yet.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Actions</h6>
                        <div class="d-flex gap-2">
                            @if($upcomingAudition->status !== 'completed')
                                <form action="{{ route('upcoming-auditions.mark-completed', $upcomingAudition) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="material-icons">check</i> Mark as Completed
                                    </button>
                                </form>
                            @endif
                            
                            <a href="{{ route('upcoming-auditions.edit', $upcomingAudition) }}" class="btn btn-warning">
                                <i class="material-icons">edit</i> Edit Event
                            </a>
                            
                            <button type="button" class="btn btn-info" onclick="alert('Feature coming soon!')">
                                <i class="material-icons">notifications</i> Send Notification
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 