@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">{{ $submission->title }}</h6>
                        <div class="d-flex gap-2 me-3">
                            <a href="{{ route('admin.submissions.index') }}" class="btn btn-sm btn-outline-light">
                                <i class="material-icons">arrow_back</i> Back
                            </a>
                            <a href="{{ route('admin.submissions.edit', $submission) }}" class="btn btn-sm btn-outline-light">
                                <i class="material-icons">edit</i> Edit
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

                <!-- Submission Information -->
                <div class="row mx-4 mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Submission Details</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Title</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->title }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Submission Type</p>
                                        <h6 class="mb-0 text-sm">{{ ucfirst($submission->submission_type) }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12">
                                        <p class="text-xs text-secondary mb-1">Description</p>
                                        <p class="text-sm text-secondary mb-0">{{ $submission->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="row mx-4 mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Student Information</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Name</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->student_name }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Email</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->student_email }}</h6>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Program</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->club }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Year Level</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->year_level }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Submission Status</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Status</p>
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
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Score</p>
                                        @if($submission->score !== null)
                                            <span class="badge badge-sm bg-gradient-primary">{{ $submission->score }}/100</span>
                                        @else
                                            <span class="text-muted">Not scored</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Submission Date</p>
                                        <h6 class="mb-0 text-sm">{{ $submission->submission_date->format('M d, Y') }}</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-xs text-secondary mb-1">Due Date</p>
                                        <h6 class="mb-0 text-sm {{ $submission->is_late ? 'text-danger' : '' }}">
                                            {{ $submission->due_date->format('M d, Y') }}
                                            @if($submission->is_late)
                                                <span class="badge badge-sm bg-gradient-danger">Late</span>
                                            @endif
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- File and Evaluation -->
                <div class="row mx-4 mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">File Attachment</h6>
                                @if($submission->file_path)
                                    <p class="text-xs text-secondary mb-1">File</p>
                                    <a href="{{ route('admin.submissions.download', $submission) }}" class="btn btn-sm btn-primary">
                                        <i class="material-icons">download</i> Download File
                                    </a>
                                @else
                                    <p class="text-muted">No file attached</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Evaluation</h6>
                                @if($submission->evaluator)
                                    <p class="text-xs text-secondary mb-1">Evaluated by</p>
                                    <h6 class="mb-0 text-sm">{{ $submission->evaluator->name }}</h6>
                                @else
                                    <p class="text-muted">Not evaluated yet</p>
                                @endif
                                @if($submission->feedback)
                                    <p class="text-xs text-secondary mb-1">Feedback</p>
                                    <p class="text-sm text-secondary mb-0">{{ $submission->feedback }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Evaluation Form -->
                @if($submission->status === 'pending')
                <div class="row mx-4 mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Evaluate Submission</h6>
                                <form action="{{ route('admin.submissions.evaluate', $submission) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="score" class="form-label">Score (0-100)</label>
                                                <input type="number" class="form-control" id="score" name="score" 
                                                       min="0" max="100" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-control" id="status" name="status" required>
                                                    <option value="">Select Status</option>
                                                    <option value="approved">Approved</option>
                                                    <option value="rejected">Rejected</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="feedback" class="form-label">Feedback</label>
                                                <textarea class="form-control" id="feedback" name="feedback" rows="3" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="evaluator_notes" class="form-label">Evaluator Notes (Optional)</label>
                                                <textarea class="form-control" id="evaluator_notes" name="evaluator_notes" rows="2"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="material-icons">grade</i> Evaluate Submission
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="row mx-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 mb-3">Actions</h6>
                                <div class="d-flex gap-2">
                                    @if($submission->status !== 'pending' && !$submission->notified_superadmin)
                                        <form action="{{ route('admin.submissions.submit-to-superadmin', $submission) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-success">
                                                <i class="material-icons">send</i> Submit to Superadmin
                                            </button>
                                        </form>
                                    @endif
                                    @if(!$submission->notified_student)
                                        <form action="{{ route('admin.submissions.notify-student', $submission) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-info">
                                                <i class="material-icons">notifications</i> Notify Student
                                            </button>
                                        </form>
                                    @endif
                                    @if($submission->notified_superadmin)
                                        <span class="badge badge-sm bg-gradient-success">Submitted to Superadmin</span>
                                    @endif
                                    @if($submission->notified_student)
                                        <span class="badge badge-sm bg-gradient-info">Student Notified</span>
                                    @endif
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