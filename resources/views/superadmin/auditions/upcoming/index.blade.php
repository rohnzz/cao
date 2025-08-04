@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Audition Events</h6>
                        <button class="btn btn-sm btn-outline-light me-3" id="filterToggle">
                            <i class="material-icons">filter_list</i> Filters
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
                            <h6 class="mb-0">Filter Audition Events</h6>
                            <button class="btn-close" id="closeFilter">
                                <i class="material-icons">close</i>
                            </button>
                        </div>
                        <div class="filter-drawer-body">
                            <form method="GET" action="{{ route('upcoming-auditions.index') }}" id="filterForm">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="venue" class="form-label">Venue</label>
                                    <select name="venue" id="venue" class="form-control">
                                        <option value="">All Venues</option>
                                        @foreach($venues as $venue)
                                            <option value="{{ $venue }}" {{ request('venue') == $venue ? 'selected' : '' }}>
                                                {{ $venue }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="audition_date" class="form-label">Event Date</label>
                                    <input type="date" name="audition_date" id="audition_date" class="form-control" 
                                           value="{{ request('audition_date') }}">
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="material-icons">search</i> Apply Filters
                                    </button>
                                    <a href="{{ route('upcoming-auditions.index') }}" class="btn btn-secondary">
                                        <i class="material-icons">clear</i> Clear Filters
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Filter Overlay -->
                <div class="filter-overlay" id="filterOverlay"></div>

                <div class="d-flex justify-content-end mx-4 mb-2 gap-2">
                    <a href="{{ route('upcoming-auditions.create') }}" class="btn btn-primary">
                        <i class="material-icons">add</i> Add New Event
                    </a>
                </div>

                <!-- Statistics Cards -->
                <div class="row mx-4 mb-3">
                    <div class="col-md-3">
                        <div class="card bg-gradient-primary text-white">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">Total Events</h6>
                                        <h4 class="mb-0">{{ $upcomingAuditions->total() }}</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="material-icons">event</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-success text-white">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">This Week</h6>
                                        <h4 class="mb-0">{{ $upcomingAuditions->where('audition_date', '<=', now()->addWeek())->count() }}</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="material-icons">schedule</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-warning text-white">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">Active</h6>
                                        <h4 class="mb-0">{{ $upcomingAuditions->where('status', 'active')->count() }}</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="material-icons">check_circle</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-info text-white">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-0">Today</h6>
                                        <h4 class="mb-0">{{ $upcomingAuditions->where('audition_date', now()->toDateString())->count() }}</h4>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="material-icons">today</i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Event Title</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Event Date</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Venue</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingAuditions as $audition)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>
                                        <h6 class="mb-0 text-sm">{{ $audition->title ?? 'Untitled Event' }}</h6>
                                        <p class="text-xs text-secondary mb-0">{{ $audition->description ?? 'No description' }}</p>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-info">
                                            {{ $audition->audition_date ? $audition->audition_date->format('M d, Y') : 'Not set' }}
                                        </span>
                                        @if($audition->audition_time)
                                            <br><small class="text-xs">{{ $audition->audition_time }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-sm bg-gradient-secondary">{{ $audition->venue ?? 'TBD' }}</span></td>
                                    <td>
                                        @php
                                            $statusClass = match($audition->status) {
                                                'active' => 'bg-gradient-success',
                                                'inactive' => 'bg-gradient-warning',
                                                'completed' => 'bg-gradient-secondary',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
                                            {{ ucfirst($audition->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('upcoming-auditions.show', $audition) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('upcoming-auditions.edit', $audition) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('upcoming-auditions.destroy', $audition) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary text-sm">No Audition Events Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $upcomingAuditions->appends(request()->query())->links() }}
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
    box-shadow: -2px 0 10px rgba(0,0,0,0.1);
    transition: right 0.3s ease;
    z-index: 1050;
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
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.filter-drawer-body {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
}

.btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
}

.filter-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1040;
    display: none;
}

.filter-overlay.active {
    display: block;
}

@media (max-width: 768px) {
    .filter-drawer {
        width: 100%;
        right: -100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('filterToggle');
    const filterDrawer = document.getElementById('filterDrawer');
    const filterOverlay = document.getElementById('filterOverlay');
    const closeFilter = document.getElementById('closeFilter');

    filterToggle.addEventListener('click', function() {
        filterDrawer.classList.add('active');
        filterOverlay.classList.add('active');
    });

    function closeFilterDrawer() {
        filterDrawer.classList.remove('active');
        filterOverlay.classList.remove('active');
    }

    closeFilter.addEventListener('click', closeFilterDrawer);
    filterOverlay.addEventListener('click', closeFilterDrawer);

    // Auto-submit form when filters change
    const filterInputs = document.querySelectorAll('#filterForm select, #filterForm input');
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
});
</script>
@endsection 