@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">My Evaluation Statistics</h6>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('admin.auditionees.evaluations.index') }}" class="btn btn-secondary">Back to Evaluations</a>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-gradient-primary text-white">
                            <div class="card-body text-center">
                                <h4 class="mb-0">{{ $stats['total_evaluations'] }}</h4>
                                <p class="text-sm mb-0">Total Evaluations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-success text-white">
                            <div class="card-body text-center">
                                <h4 class="mb-0">{{ $stats['approved_count'] }}</h4>
                                <p class="text-sm mb-0">Approved</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-warning text-white">
                            <div class="card-body text-center">
                                <h4 class="mb-0">{{ $stats['pending_approval_count'] }}</h4>
                                <p class="text-sm mb-0">Pending Approval</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-gradient-danger text-white">
                            <div class="card-body text-center">
                                <h4 class="mb-0">{{ $stats['rejected_count'] }}</h4>
                                <p class="text-sm mb-0">Rejected</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Average Scores -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Average Scores</h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0 text-primary">{{ number_format($stats['average_technical'] ?? 0, 1) }}/10</h4>
                                        <p class="text-sm mb-0">Technical Skills</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0 text-info">{{ number_format($stats['average_performance'] ?? 0, 1) }}/10</h4>
                                        <p class="text-sm mb-0">Performance</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0 text-secondary">{{ number_format($stats['average_attitude'] ?? 0, 1) }}/10</h4>
                                        <p class="text-sm mb-0">Attitude & Professionalism</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <h4 class="mb-0 text-success">{{ number_format($stats['average_overall'] ?? 0, 1) }}/10</h4>
                                        <p class="text-sm mb-0">Overall Average</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recommendation Distribution -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Recommendation Distribution</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Approved</span>
                                        <span class="badge bg-success">{{ $stats['approved_count'] }}</span>
                                    </div>
                                    <div class="progress mt-1">
                                        <div class="progress-bar bg-success" style="width: {{ $stats['total_evaluations'] > 0 ? ($stats['approved_count'] / $stats['total_evaluations']) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Pending Approval</span>
                                        <span class="badge bg-warning">{{ $stats['pending_approval_count'] }}</span>
                                    </div>
                                    <div class="progress mt-1">
                                        <div class="progress-bar bg-warning" style="width: {{ $stats['total_evaluations'] > 0 ? ($stats['pending_approval_count'] / $stats['total_evaluations']) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Rejected</span>
                                        <span class="badge bg-danger">{{ $stats['rejected_count'] }}</span>
                                    </div>
                                    <div class="progress mt-1">
                                        <div class="progress-bar bg-danger" style="width: {{ $stats['total_evaluations'] > 0 ? ($stats['rejected_count'] / $stats['total_evaluations']) * 100 : 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Evaluation Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h5 class="text-primary">{{ $stats['total_evaluations'] }}</h5>
                                            <p class="text-sm text-secondary">Total Evaluations</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h5 class="text-success">{{ $stats['total_evaluations'] > 0 ? round(($stats['approved_count'] / $stats['total_evaluations']) * 100, 1) : 0 }}%</h5>
                                            <p class="text-sm text-secondary">Approval Rate</p>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h5 class="text-info">{{ number_format($stats['average_overall'] ?? 0, 1) }}/10</h5>
                                            <p class="text-sm text-secondary">Average Score</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h5 class="text-warning">{{ $stats['pending_approval_count'] }}</h5>
                                            <p class="text-sm text-secondary">Pending Review</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 