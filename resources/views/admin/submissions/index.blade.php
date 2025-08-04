@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Submission Management</h6>
                        <div class="d-flex gap-2 me-3">
                            <button class="btn btn-sm btn-outline-light" type="button" id="filterToggle">
                                Filters
                            </button>
                        </div>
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

                <!-- Filter Drawer -->
                <div class="filter-drawer" id="filterDrawer">
                    <div class="filter-drawer-content">
                        <div class="filter-drawer-header">
                            <h6 class="mb-0">Filter Submissions</h6>
                            <button class="btn-close" id="closeFilter">
                                ×
                            </button>
                        </div>
                        <div class="filter-drawer-body">
                            <form method="GET" action="{{ route('admin.submissions.index') }}" id="filterForm">
                                <div class="mb-3">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" class="form-control" id="search" name="search" placeholder="Search by student name or email..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="program" class="form-label">Program</label>
                                    <select class="form-control" id="program" name="program">
                                        <option value="">All Programs</option>
                                        @foreach($programs as $program)
                                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>
                                                {{ $program }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="submission_type" class="form-label">Submission Type</label>
                                    <select class="form-control" id="submission_type" name="submission_type">
                                        <option value="">All Types</option>
                                        @foreach($submissionTypes as $type)
                                            <option value="{{ $type }}" {{ request('submission_type') == $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="year_level" class="form-label">Year Level</label>
                                    <select class="form-control" id="year_level" name="year_level">
                                        <option value="">All Years</option>
                                        @foreach($yearLevels as $year)
                                            <option value="{{ $year }}" {{ request('year_level') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Options</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_late" name="is_late" value="1" 
                                               {{ request('is_late') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_late">
                                            Late Submissions Only
                                        </label>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        Apply Filters
                                    </button>
                                    <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary">
                                        Clear Filters
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Filter Overlay -->
                <div class="filter-overlay" id="filterOverlay"></div>
                
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Student</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Due Date</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $submission)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>
                                        <h6 class="mb-0 text-sm">{{ $submission->student_name }}</h6>
                                        <p class="text-xs text-secondary mb-0">{{ $submission->student_email }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $submission->club }} - {{ $submission->year_level }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ Str::limit($submission->description, 50) }}</p>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-info">{{ ucfirst($submission->submission_type) }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($submission->status) {
                                                'pending' => 'bg-gradient-warning',
                                                'reviewed' => 'bg-gradient-info',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                        @if($submission->is_late)
                                            <span class="badge badge-sm bg-gradient-danger">Late</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-sm {{ $submission->is_late ? 'text-danger' : 'text-secondary' }}">
                                            {{ $submission->due_date->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($submission->file_path)
                                                <a href="{{ route('admin.submissions.download', $submission) }}" class="btn btn-sm btn-secondary">Download</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary text-sm">No Submissions Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($submissions->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $submissions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* Filter Drawer Styles */
.filter-drawer {
    position: fixed;
    top: 0;
    right: -400px;
    width: 400px;
    height: 100vh;
    background: white;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    z-index: 1050;
    transition: right 0.3s ease-in-out;
    overflow-y: auto;
}

.filter-drawer.active {
    right: 0;
}

.filter-drawer-content {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.filter-drawer-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(195deg, #42a5f5, #1e88e5);
    color: white;
}

.filter-drawer-header h6 {
    margin: 0;
    color: white;
}

.btn-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background-color 0.2s;
}

.btn-close:hover {
    background-color: rgba(255,255,255,0.2);
}

.filter-drawer-body {
    padding: 1.5rem;
    flex: 1;
}

.filter-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1040;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease-in-out;
}

.filter-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .filter-drawer {
        width: 100%;
        right: -100%;
    }
}

/* Animation for filter toggle button */
#filterToggle {
    transition: all 0.2s ease;
}

#filterToggle:hover {
    transform: scale(1.05);
}

/* Form styling improvements */
.filter-drawer-body .form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.filter-drawer-body .form-control:focus {
    border-color: #42a5f5;
    box-shadow: 0 0 0 0.2rem rgba(66, 165, 245, 0.25);
}

.filter-drawer-body .btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.2s;
}

.filter-drawer-body .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('filterToggle');
    const filterDrawer = document.getElementById('filterDrawer');
    const filterOverlay = document.getElementById('filterOverlay');
    const closeFilter = document.getElementById('closeFilter');

    // Open filter drawer
    filterToggle.addEventListener('click', function() {
        filterDrawer.classList.add('active');
        filterOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });

    // Close filter drawer
    function closeFilterDrawer() {
        filterDrawer.classList.remove('active');
        filterOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    closeFilter.addEventListener('click', closeFilterDrawer);
    filterOverlay.addEventListener('click', closeFilterDrawer);

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && filterDrawer.classList.contains('active')) {
            closeFilterDrawer();
        }
    });

    // Auto-submit form when filters change (optional)
    const filterForm = document.getElementById('filterForm');
    const filterSelects = filterForm.querySelectorAll('select');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            // Uncomment the line below if you want auto-submit on filter change
            // filterForm.submit();
        });
    });
});
</script>
@endsection 