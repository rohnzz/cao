@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Auditionee Records</h6>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                @if(session('success'))
                    <div class="alert alert-success mx-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger mx-4">{{ session('error') }}</div>
                @endif
                

                
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Program</th>                  
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Year Level</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Institute</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Gender</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($auditionees as $auditionee)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td><h6 class="mb-0 text-sm">{{ $auditionee->user->name ?? 'N/A' }}</h6></td>
                                    <td>{{ $auditionee->user->email ?? 'N/A' }}</td>
                                    <td>{{ $auditionee->program ?? 'N/A' }}</td>

                                    
                                    <td>{{ $auditionee->year_level ?? 'N/A' }}</td>
                                    <td>{{ $auditionee->institute ?? 'N/A' }}</td>
                                    <td>{{ ucfirst($auditionee->gender ?? 'N/A') }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($auditionee->status) {
                                                'pending' => 'bg-gradient-warning',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
{{ $auditionee->status === 'registered' ? 'Pending' : ucfirst($auditionee->status) }}
                                        </span>
                                    </td>
                                                                        <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editAuditionee({{ $auditionee->id }}, '{{ addslashes($auditionee->user->name ?? '') }}', '{{ addslashes($auditionee->user->email ?? '') }}', '{{ addslashes($auditionee->contact_number ?? '') }}', '{{ addslashes($auditionee->gender ?? '') }}', '{{ addslashes($auditionee->program ?? '') }}', '{{ addslashes($auditionee->year_level ?? '') }}', '{{ addslashes($auditionee->institute ?? '') }}', '{{ addslashes($auditionee->audition_details ?? '') }}', '{{ addslashes($auditionee->previous_experience ?? '') }}', '{{ addslashes($auditionee->final_notes ?? '') }}')">Edit</button>
                                        <a href="{{ route('audition-registrations.show', $auditionee->id) }}" class="btn btn-sm btn-info">View</a>

                                        {{-- Superadmin should not evaluate, so we don't show this --}}
                                        {{-- <a href="{{ route('admin.auditionees.evaluate', $auditionee->id) }}" class="btn btn-sm btn-success">Evaluate</a> --}}

                                        <form action="{{ route('admin.auditionees.destroy', $auditionee->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this auditionee record?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-secondary text-sm">No Auditionee Records Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($auditionees->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $auditionees->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



<!-- Edit Auditionee Modal -->
<div class="modal fade" id="editAuditioneeModal" tabindex="-1" aria-labelledby="editAuditioneeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAuditioneeModalLabel">Edit Auditionee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editAuditioneeForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="edit_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="edit_email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="edit_phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="edit_phone" name="phone" required>
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="edit_gender" class="form-label">Gender</label>
                                <select class="form-control" id="edit_gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('gender')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                                         <div class="row">
                         <div class="col-md-6">
                             <div class="form-group mb-3">
                                 <label for="edit_program" class="form-label">Program</label>
                                 <input type="text" class="form-control" id="edit_program" name="program" required>
                                 @error('program')
                                     <div class="text-danger">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>
                         <div class="col-md-6">
                             <div class="form-group mb-3">
                                 <label for="edit_year_level" class="form-label">Year Level</label>
                                 <input type="text" class="form-control" id="edit_year_level" name="year_level" required>
                                 @error('year_level')
                                     <div class="text-danger">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-12">
                             <div class="form-group mb-3">
                                 <label for="edit_institute" class="form-label">Institute (Optional)</label>
                                 <input type="text" class="form-control" id="edit_institute" name="institute">
                                 @error('institute')
                                     <div class="text-danger">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>
                     </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="edit_audition_details" class="form-label">Audition Details (Optional)</label>
                                <textarea class="form-control" id="edit_audition_details" name="audition_details" rows="3"></textarea>
                                @error('audition_details')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="edit_previous_experience" class="form-label">Previous Experience (Optional)</label>
                                <textarea class="form-control" id="edit_previous_experience" name="previous_experience" rows="3"></textarea>
                                @error('previous_experience')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label for="edit_notes" class="form-label">Notes (Optional)</label>
                                <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                                @error('notes')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="material-icons me-1">edit</i> Update Auditionee Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editAuditionee(id, name, email, phone, gender, program, yearLevel, institute, auditionDetails, previousExperience, notes) {
    // Debug: Log the received data
    console.log('Received data:', { id, name, email, phone, gender, program, yearLevel, institute, auditionDetails, previousExperience, notes });
    
    // Set the form action
    document.getElementById('editAuditioneeForm').action = '{{ route("admin.auditionees.index") }}/' + id;
    
    // Fill the form fields
    document.getElementById('edit_name').value = name || '';
    document.getElementById('edit_email').value = email || '';
    document.getElementById('edit_phone').value = phone || '';
    document.getElementById('edit_gender').value = gender || '';
    document.getElementById('edit_program').value = program || '';
    document.getElementById('edit_year_level').value = yearLevel || '';
    document.getElementById('edit_institute').value = institute || '';
    document.getElementById('edit_audition_details').value = auditionDetails || '';
    document.getElementById('edit_previous_experience').value = previousExperience || '';
    document.getElementById('edit_notes').value = notes || '';
    
    // Show the modal
    new bootstrap.Modal(document.getElementById('editAuditioneeModal')).show();
}
</script>

@endsection 