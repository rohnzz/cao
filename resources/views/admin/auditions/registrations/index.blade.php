@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Audition Management</h6>
                        <button class="btn btn-sm btn-outline-light me-3" id="filterToggle">
                            Filters
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                @if(session('success'))
                    <div class="alert alert-success mx-4">{{ session('success') }}</div>
                @endif

                <!-- Filter Drawer -->
                <div class="filter-drawer" id="filterDrawer">
                    <div class="filter-drawer-content">
                        <div class="filter-drawer-header">
                            <h6 class="mb-0">Filter Auditions</h6>
                            <button class="btn-close" id="closeFilter">
                                ×
                            </button>
                        </div>
                        <div class="filter-drawer-body">
                            <form method="GET" action="{{ route('audition-registrations.index') }}" id="filterForm">
                                <div class="mb-3">
                                    <label for="program" class="form-label">Program</label>
                                    <select name="program" id="program" class="form-control">
                                        <option value="">All Programs</option>
                                        @foreach($programs as $program)
                                            <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>
                                                {{ $program }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="year_level" class="form-label">Year Level</label>
                                    <select name="year_level" id="year_level" class="form-control">
                                        <option value="">All Year Levels</option>
                                        @foreach($yearLevels as $yearLevel)
                                            <option value="{{ $yearLevel }}" {{ request('year_level') == $yearLevel ? 'selected' : '' }}>
                                                {{ $yearLevel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select name="gender" id="gender" class="form-control">
                                        <option value="">All Genders</option>
                                        @foreach($genders as $gender)
                                            <option value="{{ $gender }}" {{ request('gender') == $gender ? 'selected' : '' }}>
                                                {{ ucfirst($gender) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="document_status" class="form-label">Document Status</label>
                                    <select name="document_status" id="document_status" class="form-control">
                                        <option value="">All Statuses</option>
                                        @foreach($documentStatuses as $status)
                                            <option value="{{ $status }}" {{ request('document_status') == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Registration Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        Apply Filters
                                    </button>
                                    <a href="{{ route('audition-registrations.index') }}" class="btn btn-secondary">
                                        Clear Filters
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Filter Overlay -->
                <div class="filter-overlay" id="filterOverlay"></div>

                <div class="d-flex justify-content-end mx-4 mb-2 gap-2">
                    <a href="{{ route('audition-evaluations.statistics') }}" class="btn btn-info">
                        View Statistics
                    </a>
                    <!--<a href="{{ route('audition-registrations.create') }}" class="btn btn-primary">
                        <i class="material-icons">add</i> Register for Audition
                    </a>   -->
                </div>

                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Program</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Year Level</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Gender</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Document Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Registration Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($registrations as $registration)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>
                                        <h6 class="mb-0 text-sm">{{ $registration->user->name }}</h6>
                                        <p class="text-xs text-secondary mb-0">{{ $registration->user->email }}</p>
                                    </td>
                                    <td><span class="badge badge-sm bg-gradient-primary">{{ $registration->program }}</span></td>
                                    <td><span class="badge badge-sm bg-gradient-info">{{ $registration->year_level }}</span></td>
                                    <td><span class="badge badge-sm bg-gradient-secondary">{{ ucfirst($registration->gender) }}</span></td>
                                    <td>
                                        @php
                                            $documentStatusClass = match($registration->document_status) {
                                                'pending' => 'bg-gradient-warning',
                                                'submitted' => 'bg-gradient-info',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $documentStatusClass }}">
                                            {{ ucfirst($registration->document_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($registration->status) {
                                                'registered' => 'bg-gradient-warning',
                                                'evaluated' => 'bg-gradient-info',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
                                            {{ ucfirst($registration->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('audition-registrations.show', $registration) }}" class="btn btn-sm btn-info">View</a>
                                        @if($registration->status === 'registered')
                                            <a href="{{ route('auditions.evaluations.create', $registration) }}" class="btn btn-sm btn-success">Evaluate</a>
                                        @endif
                                        <a href="{{ route('audition-registrations.edit', $registration) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('audition-registrations.destroy', $registration) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary text-sm">No Audition Registrations Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $registrations->links() }}
                </div>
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