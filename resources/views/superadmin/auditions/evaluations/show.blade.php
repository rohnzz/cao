@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Evaluation Details</h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                                 <div class="d-flex justify-content-end mb-3">
                     @if($evaluation->auditionRegistration)
                         <a href="{{ route('audition-registrations.show', $evaluation->auditionRegistration->id) }}" class="btn btn-secondary me-2">Back to Registration</a>
                     @else
                         <a href="{{ route('audition-registrations.index') }}" class="btn btn-secondary me-2">Back to Registrations</a>
                     @endif
                     <a href="{{ route('auditions.evaluations.edit', $evaluation) }}" class="btn btn-warning">Edit Evaluation</a>
                 </div>

                <!-- Evaluation Information -->
                <div class="row">
                                         <div class="col-md-6">
                         <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Auditionee Information</h6>
                         @if($evaluation->auditionRegistration)
                             <div class="mb-3">
                                 <label class="form-label text-sm font-weight-bold">Name:</label>
                                 <p class="text-sm">{{ $evaluation->auditionRegistration->user->name ?? 'N/A' }}</p>
                             </div>
                             <div class="mb-3">
                                 <label class="form-label text-sm font-weight-bold">Program:</label>
                                 <p class="text-sm">{{ $evaluation->auditionRegistration->program ?? 'N/A' }}</p>
                             </div>
                             <div class="mb-3">
                                 <label class="form-label text-sm font-weight-bold">Year Level:</label>
                                 <p class="text-sm">{{ $evaluation->auditionRegistration->year_level ?? 'N/A' }}</p>
                             </div>
                         @else
                             <div class="alert alert-warning">
                                 <strong>Warning:</strong> Audition registration not found. This evaluation may be linked to an old record.
                             </div>
                         @endif
                     </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Evaluation Information</h6>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Evaluator:</label>
                            <p class="text-sm">{{ $evaluation->evaluator->name ?? 'Unknown Evaluator' }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Evaluation Date:</label>
                            <p class="text-sm">{{ $evaluation->created_at->format('F j, Y g:i A') }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-sm font-weight-bold">Recommendation:</label>
                            @php
                                $recommendationClass = match($evaluation->recommendation) {
                                    'approve' => 'bg-gradient-success',
                                    'reject' => 'bg-gradient-danger',
                                    'conditional' => 'bg-gradient-warning',
                                    default => 'bg-gradient-secondary'
                                };
                            @endphp
                            <span class="badge badge-sm {{ $recommendationClass }}">
                                {{ $evaluation->recommendation_text ?? 'Pending' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Scoring Results -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Scoring Results</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-gradient-primary text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $evaluation->technical_score }}/10</h4>
                                        <p class="text-sm mb-0">Technical Skills</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-info text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $evaluation->performance_score }}/10</h4>
                                        <p class="text-sm mb-0">Performance</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-secondary text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $evaluation->attitude_score }}/10</h4>
                                        <p class="text-sm mb-0">Attitude & Professionalism</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-gradient-success text-white">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0">{{ $evaluation->overall_score }}/10</h4>
                                        <p class="text-sm mb-0">Overall Score</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feedback Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Detailed Feedback</h6>
                        
                        @if($evaluation->technical_feedback)
                            <div class="mb-4">
                                <label class="form-label text-sm font-weight-bold">Technical Skills Feedback:</label>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="text-sm mb-0">{{ $evaluation->technical_feedback }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($evaluation->performance_feedback)
                            <div class="mb-4">
                                <label class="form-label text-sm font-weight-bold">Performance Feedback:</label>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="text-sm mb-0">{{ $evaluation->performance_feedback }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($evaluation->attitude_feedback)
                            <div class="mb-4">
                                <label class="form-label text-sm font-weight-bold">Attitude & Professionalism Feedback:</label>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="text-sm mb-0">{{ $evaluation->attitude_feedback }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($evaluation->overall_feedback)
                            <div class="mb-4">
                                <label class="form-label text-sm font-weight-bold">Overall Feedback:</label>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="text-sm mb-0">{{ $evaluation->overall_feedback }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Score Breakdown Chart -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Score Breakdown</h6>
                        <div class="card">
                            <div class="card-body">
                                <canvas id="scoreChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('scoreChart').getContext('2d');
    const scoreChart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Technical Skills', 'Performance', 'Attitude & Professionalism'],
            datasets: [{
                label: 'Score',
                data: [
                    {{ $evaluation->technical_score }},
                    {{ $evaluation->performance_score }},
                    {{ $evaluation->attitude_score }}
                ],
                backgroundColor: 'rgba(66, 165, 245, 0.2)',
                borderColor: 'rgba(66, 165, 245, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(66, 165, 245, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(66, 165, 245, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    beginAtZero: true,
                    max: 10,
                    ticks: {
                        stepSize: 2
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endsection 