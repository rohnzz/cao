@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Edit Auditionee</h6>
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

                <form method="POST" action="{{ route('audition-registrations.update', $auditionRegistration) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="program" class="form-label">Program *</label>
                                <select name="program" id="program" class="form-control @error('program') is-invalid @enderror" required>
                                    <option value="">Select Program</option>
                                    <option value="Bachelor of Science in Information Technology" {{ old('program', $auditionRegistration->program) == 'Bachelor of Science in Information Technology' ? 'selected' : '' }}>
                                        Bachelor of Science in Information Technology
                                    </option>
                                    <option value="Bachelor of Science in Computer Science" {{ old('program', $auditionRegistration->program) == 'Bachelor of Science in Computer Science' ? 'selected' : '' }}>
                                        Bachelor of Science in Computer Science
                                    </option>
                                    <option value="Bachelor of Science in Information Systems" {{ old('program', $auditionRegistration->program) == 'Bachelor of Science in Information Systems' ? 'selected' : '' }}>
                                        Bachelor of Science in Information Systems
                                    </option>
                                    <option value="Bachelor of Science in Business Administration" {{ old('program', $auditionRegistration->program) == 'Bachelor of Science in Business Administration' ? 'selected' : '' }}>
                                        Bachelor of Science in Business Administration
                                    </option>
                                    <option value="Bachelor of Arts in Communication" {{ old('program', $auditionRegistration->program) == 'Bachelor of Arts in Communication' ? 'selected' : '' }}>
                                        Bachelor of Arts in Communication
                                    </option>
                                </select>
                                @error('program')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="year_level" class="form-label">Year Level *</label>
                                <select name="year_level" id="year_level" class="form-control @error('year_level') is-invalid @enderror" required>
                                    <option value="">Select Year Level</option>
                                    <option value="1st Year" {{ old('year_level', $auditionRegistration->year_level) == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                    <option value="2nd Year" {{ old('year_level', $auditionRegistration->year_level) == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                    <option value="3rd Year" {{ old('year_level', $auditionRegistration->year_level) == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                    <option value="4th Year" {{ old('year_level', $auditionRegistration->year_level) == '4th Year' ? 'selected' : '' }}>4th Year</option>
                                </select>
                                @error('year_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="institute" class="form-label">Institute</label>
                                <input type="text" name="institute" id="institute" class="form-control @error('institute') is-invalid @enderror" 
                                       value="{{ old('institute', $auditionRegistration->institute) }}" placeholder="Enter institute name">
                                @error('institute')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gender" class="form-label">Gender *</label>
                                <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $auditionRegistration->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $auditionRegistration->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $auditionRegistration->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contact_number" class="form-label">Contact Number *</label>
                                <input type="text" name="contact_number" id="contact_number" class="form-control @error('contact_number') is-invalid @enderror" 
                                       value="{{ old('contact_number', $auditionRegistration->contact_number) }}" placeholder="Enter contact number" required>
                                @error('contact_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="emergency_contact" class="form-label">Emergency Contact</label>
                                <input type="text" name="emergency_contact" id="emergency_contact" class="form-control @error('emergency_contact') is-invalid @enderror" 
                                       value="{{ old('emergency_contact', $auditionRegistration->emergency_contact) }}" placeholder="Enter emergency contact">
                                @error('emergency_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_status" class="form-label">Document Status *</label>
                                <select name="document_status" id="document_status" class="form-control @error('document_status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('document_status', $auditionRegistration->document_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="submitted" {{ old('document_status', $auditionRegistration->document_status) == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                    <option value="approved" {{ old('document_status', $auditionRegistration->document_status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('document_status', $auditionRegistration->document_status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('document_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status" class="form-label">Registration Status *</label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="pending" {{ old('status', $auditionRegistration->status) == 'pending' ? 'selected' : '' }}>Pending</option>

                                    <option value="approved" {{ old('status', $auditionRegistration->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status', $auditionRegistration->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="audition_details" class="form-label">Audition Details</label>
                        <textarea name="audition_details" id="audition_details" rows="3" class="form-control @error('audition_details') is-invalid @enderror" 
                                  placeholder="Describe what you will be performing or showcasing during the audition">{{ old('audition_details', $auditionRegistration->audition_details) }}</textarea>
                        @error('audition_details')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="previous_experience" class="form-label">Previous Experience</label>
                        <textarea name="previous_experience" id="previous_experience" rows="3" class="form-control @error('previous_experience') is-invalid @enderror" 
                                  placeholder="Describe any relevant previous experience, training, or achievements">{{ old('previous_experience', $auditionRegistration->previous_experience) }}</textarea>
                        @error('previous_experience')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('audition-registrations.show', $auditionRegistration) }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Registration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 