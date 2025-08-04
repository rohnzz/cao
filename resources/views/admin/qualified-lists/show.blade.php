@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Qualified List Details</h6>
                        <div class="d-flex gap-2 me-3">
                            <a href="{{ route('qualified-lists.index') }}" class="btn btn-sm btn-outline-light">Back</a>
                            @if($qualifiedList->status === 'approved')
                                <a href="{{ route('qualified-lists.export-excel', $qualifiedList) }}" class="btn btn-sm btn-outline-light">Export Excel</a>
                                <a href="{{ route('qualified-lists.export-pdf', $qualifiedList) }}" class="btn btn-sm btn-outline-light">Export PDF</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                <!-- List Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">List Information</h6>
                        <div class="mb-3">
                            <strong>Name:</strong> {{ $qualifiedList->name }}
                        </div>
                        <div class="mb-3">
                            <strong>Date:</strong> {{ $qualifiedList->created_at->format('M d, Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>Description:</strong> {{ $qualifiedList->description ?: 'No description provided' }}
                        </div>
                        <div class="mb-3">
                            <strong>Status:</strong> {!! $qualifiedList->status_badge !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">Submission Details</h6>
                        <div class="mb-3">
                            <strong>Created By:</strong> {{ $qualifiedList->submittedBy ? $qualifiedList->submittedBy->name : 'N/A' }}
                        </div>
                        <div class="mb-3">
                            <strong>Created At:</strong> {{ $qualifiedList->created_at->format('M d, Y g:i A') }}
                        </div>
                        @if($qualifiedList->submitted_at)
                            <div class="mb-3">
                                <strong>Submitted At:</strong> {{ $qualifiedList->submitted_at->format('M d, Y g:i A') }}
                            </div>
                        @endif
                        @if($qualifiedList->approved_by)
                            <div class="mb-3">
                                <strong>Approved By:</strong> {{ $qualifiedList->approvedBy ? $qualifiedList->approvedBy->name : 'N/A' }}
                            </div>
                            <div class="mb-3">
                                <strong>Approved At:</strong> {{ $qualifiedList->approved_at->format('M d, Y g:i A') }}
                            </div>
                        @endif
                        @if($qualifiedList->rejection_reason)
                            <div class="mb-3">
                                <strong>Rejection Reason:</strong> {{ $qualifiedList->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons for Draft Status -->
                @if($qualifiedList->status === 'draft')
                    <div class="mb-4">
                        <div class="d-flex gap-2">
                            <a href="{{ route('qualified-lists.edit', $qualifiedList) }}" class="btn btn-primary">Edit List</a>
                            <form action="{{ route('qualified-lists.submit', $qualifiedList) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Submit this list for approval?')">Submit for Approval</button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Students List -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">Qualified Students ({{ $qualifiedList->items->count() }})</h6>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Year & Course</th>
                                    <th>Institute</th>
                                    <th>Gender</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($qualifiedList->items as $item)
                                <tr>
                                    <td>{{ $item->auditionRegistration->user->name ?? 'N/A' }}</td>
                                    <td>{{ $item->auditionRegistration->user->email ?? 'N/A' }}</td>
                                    <td>{{ $item->auditionRegistration->year_level ?? 'N/A' }} - {{ $item->auditionRegistration->program ?? 'N/A' }}</td>
                                    <td>{{ $item->auditionRegistration->institute ?? 'N/A' }}</td>
                                    <td>{{ ucfirst($item->auditionRegistration->gender ?? 'N/A') }}</td>
                                    <td>{{ $item->notes ?: 'No notes' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="text-sm text-secondary mb-0">No students in this list.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 