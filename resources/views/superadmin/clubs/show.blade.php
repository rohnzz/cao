@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">{{ $club->name }}</h6>
                        <div class="d-flex gap-2 me-3">
                            <a href="{{ route('clubs.index') }}" class="btn btn-sm btn-outline-light">
                                Back
                            </a>
                            <a href="{{ route('clubs.edit', $club) }}" class="btn btn-sm btn-outline-light">
                                Edit
                            </a>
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

                <!-- Club Information -->
                <div class="row mx-4 mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Club Details</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Club Name</p>
                                        <h6 class="mb-0 text-sm">{{ $club->name }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Club ID</p>
                                        <h6 class="mb-0 text-sm">#{{ $club->id }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Head Coach</p>
                                        <h6 class="mb-0 text-sm">
                                            @if($club->headCoach)
                                                {{ $club->headCoach->name }}
                                            @else
                                                <span class="text-muted">Not assigned</span>
                                            @endif
                                        </h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Created Date</p>
                                        <h6 class="mb-0 text-sm">{{ $club->created_at->format('M d, Y') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="row mx-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Additional Information</h6>
                                <p class="text-sm text-secondary mb-0">
                                    This club was created on {{ $club->created_at->format('F d, Y') }} 
                                    and has been active for {{ $club->created_at->diffForHumans() }}.
                                    @if($club->headCoach)
                                        The club is currently managed by {{ $club->headCoach->name }}.
                                    @else
                                        No head coach has been assigned to this club yet.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection 