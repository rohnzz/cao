@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">My Evaluations</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                @if(session('success'))
                    <div class="alert alert-success mx-4">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger mx-4">{{ session('error') }}</div>
                @endif
                
                <div class="d-flex justify-content-end mx-4 mb-2">
                    <a href="{{ route('admin.auditionees.index') }}" class="btn btn-primary">View Records</a>
                </div>
                
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Student</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Program</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Scores</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Recommendation</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $evaluation)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>
                                        @if($evaluation->auditionRegistration)
                                            <h6 class="mb-0 text-sm">{{ $evaluation->auditionRegistration->user->name ?? 'N/A' }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $evaluation->auditionRegistration->user->email ?? 'N/A' }}</p>
                                        @else
                                            <h6 class="mb-0 text-sm text-warning">Registration Not Found</h6>
                                            <p class="text-xs text-secondary mb-0">ID: {{ $evaluation->audition_registration_id }}</p>
                                        @endif
                                    </td>
                                    <td>{{ $evaluation->auditionRegistration->program ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-sm bg-gradient-primary">{{ $evaluation->technical_score }}/10</span>
                                        <span class="badge badge-sm bg-gradient-info">{{ $evaluation->performance_score }}/10</span>
                                        <span class="badge badge-sm bg-gradient-success">{{ $evaluation->overall_score }}/10</span>
                                    </td>
                                    <td>
                                        @php
                                            $recommendationClass = match($evaluation->recommendation) {
                                                'approve' => 'bg-gradient-success',
                                                'reject' => 'bg-gradient-danger',
                                                'pending_approval' => 'bg-gradient-warning',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $recommendationClass }}">
                                            {{ $evaluation->recommendation_text ?? 'Pending' }}
                                        </span>
                                    </td>
                                    <td>
                                        <p class="text-sm mb-0">{{ $evaluation->created_at->format('M d, Y') }}</p>
                                        <p class="text-xs text-secondary mb-0">{{ $evaluation->created_at->format('g:i A') }}</p>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.auditionees.evaluations.show', $evaluation) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('admin.auditionees.evaluations.edit', $evaluation) }}" class="btn btn-sm btn-warning">Edit</a>
                                        @if($evaluation->auditionRegistration)
                                            <a href="{{ route('admin.auditionees.show', $evaluation->auditionRegistration->id) }}" class="btn btn-sm btn-success">Record</a>
                                        @else
                                            <span class="btn btn-sm btn-secondary disabled">Record</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary text-sm">No Evaluations Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($evaluations->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $evaluations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 