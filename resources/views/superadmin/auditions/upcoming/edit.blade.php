@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Edit Upcoming Audition</h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('upcoming-auditions.update', $upcomingAudition) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Audition Schedule Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">
                            Audition Schedule
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="audition_date" class="form-label fw-bold text-dark">
                                        <i class="material-icons text-primary" style="font-size: 16px; margin-right: 4px;">event</i>Audition Date *
                                    </label>
                                    <input type="date" name="audition_date" id="audition_date" class="form-control @error('audition_date') is-invalid @enderror" 
                                           value="{{ old('audition_date', $upcomingAudition->audition_date ? $upcomingAudition->audition_date->format('Y-m-d') : '') }}" required style="font-size: 16px; padding: 12px; cursor: pointer;">
                                    @error('audition_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="audition_time" class="form-label fw-bold text-dark">
                                        <i class="material-icons text-primary" style="font-size: 16px; margin-right: 4px;">schedule</i>Audition Time *
                                    </label>
                                    <input type="time" name="audition_time" id="audition_time" class="form-control @error('audition_time') is-invalid @enderror" 
                                           value="{{ old('audition_time', $upcomingAudition->audition_time) }}" required style="font-size: 16px; padding: 12px; cursor: pointer;">
                                    @error('audition_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="venue" class="form-label fw-bold text-dark">Venue *</label>
                                    <input type="text" name="venue" id="venue" class="form-control @error('venue') is-invalid @enderror" 
                                           value="{{ old('venue', $upcomingAudition->venue) }}" placeholder="Enter venue" required style="font-size: 16px; padding: 12px;">
                                    @error('venue')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">
                            Status & Requirements
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label fw-bold text-dark">Status *</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required style="font-size: 16px; padding: 12px;">
                                        <option value="">Select Status</option>
                                        <option value="pending" {{ old('status', $upcomingAudition->status) == 'pending' ? 'selected' : '' }}>Pending</option>
    
                                        <option value="approved" {{ old('status', $upcomingAudition->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ old('status', $upcomingAudition->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ old('status', $upcomingAudition->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="requirements" class="form-label fw-bold text-dark">Requirements</label>
                                    <textarea name="requirements" id="requirements" rows="3" class="form-control @error('requirements') is-invalid @enderror" 
                                              placeholder="Enter audition requirements" style="font-size: 16px; padding: 12px;">{{ old('requirements', $upcomingAudition->requirements) }}</textarea>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Audition Details Section -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">
                            Audition Details
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="audition_details" class="form-label fw-bold text-dark">Audition Details</label>
                                    <textarea name="audition_details" id="audition_details" rows="4" class="form-control @error('audition_details') is-invalid @enderror" 
                                              placeholder="Describe what the audition will involve..." style="font-size: 16px; padding: 12px;">{{ old('audition_details', $upcomingAudition->audition_details) }}</textarea>
                                    @error('audition_details')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="previous_experience" class="form-label fw-bold text-dark">Previous Experience</label>
                                    <textarea name="previous_experience" id="previous_experience" rows="4" class="form-control @error('previous_experience') is-invalid @enderror" 
                                              placeholder="List any relevant previous experience..." style="font-size: 16px; padding: 12px;">{{ old('previous_experience', $upcomingAudition->previous_experience) }}</textarea>
                                    @error('previous_experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('upcoming-auditions.show', $upcomingAudition) }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons">save</i> Update Audition
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Make entire date/time inputs clickable with visual feedback */
input[type="date"],
input[type="time"] {
    cursor: pointer !important;
    transition: all 0.3s ease;
}

/* Hover effect for the entire input */
input[type="date"]:hover,
input[type="time"]:hover {
    background-color: #f8f9fa !important;
    border-color: #42a5f5 !important;
    box-shadow: 0 0 0 0.2rem rgba(66, 165, 245, 0.25) !important;
}

/* Focus effect */
input[type="date"]:focus,
input[type="time"]:focus {
    background-color: #fff !important;
    border-color: #42a5f5 !important;
    box-shadow: 0 0 0 0.2rem rgba(66, 165, 245, 0.25) !important;
}

/* Simple calendar picker icon styling */
input[type="date"]::-webkit-calendar-picker-indicator,
input[type="time"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: 0.7;
}

/* Firefox */
input[type="date"]::-moz-calendar-picker-indicator,
input[type="time"]::-moz-calendar-picker-indicator {
    cursor: pointer;
    opacity: 0.7;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click event listeners to make the entire field clickable
    const dateInput = document.getElementById('audition_date');
    const timeInput = document.getElementById('audition_time');
    
    // Make the entire input field trigger the date/time picker
    dateInput.addEventListener('click', function() {
        this.showPicker();
    });
    
    timeInput.addEventListener('click', function() {
        this.showPicker();
    });
});
</script>
@endsection 