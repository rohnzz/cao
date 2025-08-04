@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Manage Clubs</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                @if(session('success'))
                    <div class="alert alert-success mx-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger mx-4">{{ session('error') }}</div>
                @endif
                <div class="d-flex justify-content-end mx-4 mb-2 gap-2">
                    <a href="{{ route('manage.users.index') }}" class="btn btn-info">Manage Users</a>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClubModal">
                        Add Club
                    </button>
                </div>
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Club Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Head Coach</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clubs as $club)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td><h6 class="mb-0 text-sm">{{ $club->name }}</h6></td>
                                    <td>{{ $club->headCoach ? $club->headCoach->name : 'None' }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editClub({{ $club->id }}, '{{ $club->name }}', {{ $club->head_coach_id ?? 'null' }})">Edit</button>
                                        <form action="{{ route('clubs.destroy', $club) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this club?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary text-sm">No Clubs Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Club Modal -->
<div class="modal fade" id="addClubModal" tabindex="-1" aria-labelledby="addClubModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addClubModalLabel">Add New Club</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('clubs.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Club Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="head_coach_id" class="form-label">Head Coach</label>
                        <select name="head_coach_id" id="head_coach_id" class="form-control">
                            <option value="">None</option>
                            @foreach($headCoaches as $coach)
                                <option value="{{ $coach->id }}" {{ old('head_coach_id') == $coach->id ? 'selected' : '' }}>{{ $coach->name }}</option>
                            @endforeach
                        </select>
                        @error('head_coach_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Club</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Club Modal -->
<div class="modal fade" id="editClubModal" tabindex="-1" aria-labelledby="editClubModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editClubModalLabel">Edit Club</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editClubForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Club Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="edit_head_coach_id" class="form-label">Head Coach</label>
                        <select name="head_coach_id" id="edit_head_coach_id" class="form-control">
                            <option value="">None</option>
                            @foreach($headCoaches as $coach)
                                <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                            @endforeach
                        </select>
                        @error('head_coach_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Club</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editClub(id, name, headCoachId) {
    // Set the form action
    document.getElementById('editClubForm').action = '{{ route("clubs.index") }}/' + id;
    
    // Fill the form fields
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_head_coach_id').value = headCoachId || '';
    
    // Show the modal
    new bootstrap.Modal(document.getElementById('editClubModal')).show();
}
</script>

@endsection 