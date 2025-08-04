@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">{{ $auditionRegistration->user->name ?? 'Auditionee Profile' }}</h6>
                        <div class="d-flex gap-2 me-3">
                            <a href="{{ route('audition-registrations.index') }}" class="btn btn-sm btn-outline-light">
                                <i class="material-icons">arrow_back</i> Back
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

                <!-- Auditionee Information -->
                <div class="row mx-4 mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Auditionee Details</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Full Name</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->user->name ?? 'N/A' }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Email Address</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->user->email ?? 'N/A' }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Phone Number</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->contact_number }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Gender</p>
                                        <h6 class="mb-0 text-sm">{{ ucfirst($auditionRegistration->gender) }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Program</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->program }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Year Level</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->year_level }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Institute</p>
                                        <h6 class="mb-0 text-sm">{{ $auditionRegistration->institute ?? 'N/A' }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Status</p>
                                        @php
                                            $statusClass = match($auditionRegistration->status) {
                                                'registered' => 'bg-gradient-warning',
                                                'pending' => 'bg-gradient-warning',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
                                            {{ ucfirst($auditionRegistration->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Document Status</p>
                                        @php
                                            $documentStatusClass = match($auditionRegistration->document_status) {
                                                'pending' => 'bg-gradient-warning',
                                                'submitted' => 'bg-gradient-info',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $documentStatusClass }}">
                                            {{ ucfirst($auditionRegistration->document_status) }}
                                        </span>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Record ID</p>
                                        <h6 class="mb-0 text-sm">#{{ $auditionRegistration->id }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                @if($auditionRegistration->audition_details || $auditionRegistration->previous_experience)
                <div class="row mx-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Additional Information</h6>
                                @if($auditionRegistration->audition_details)
                                <div class="mb-3">
                                    <p class="text-xs text-secondary mb-1">Audition Details</p>
                                    <p class="text-sm text-secondary mb-0">{{ $auditionRegistration->audition_details }}</p>
                                </div>
                                @endif
                                @if($auditionRegistration->previous_experience)
                                <div class="mb-3">
                                    <p class="text-xs text-secondary mb-1">Previous Experience</p>
                                    <p class="text-sm text-secondary mb-0">{{ $auditionRegistration->previous_experience }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 