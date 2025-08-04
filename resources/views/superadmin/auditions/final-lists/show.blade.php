@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Final List Review</h6>
                        <a href="{{ route('superadmin.auditions.final-lists.index') }}" class="btn btn-sm btn-outline-light me-3">
                            Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body px-4 pb-2">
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
                            <strong>Name:</strong> {{ $finalList->name }}
                        </div>
                        <div class="mb-3">
                            <strong>Date:</strong> {{ $finalList->list_date ? $finalList->list_date->format('M d, Y') : $finalList->created_at->format('M d, Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>Description:</strong> {{ $finalList->description ?: 'No description provided' }}
                        </div>
                        <div class="mb-3">
                            <strong>Status:</strong> {!! $finalList->status_badge !!}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">Submission Details</h6>
                        <div class="mb-3">
                            <strong>Submitted By:</strong> {{ $finalList->submittedBy ? $finalList->submittedBy->name : 'N/A' }}
                        </div>
                        <div class="mb-3">
                            <strong>Created At:</strong> {{ $finalList->created_at->format('M d, Y g:i A') }}
                        </div>
                        @if($finalList->submitted_at)
                            <div class="mb-3">
                                <strong>Submitted At:</strong> {{ $finalList->submitted_at->format('M d, Y g:i A') }}
                            </div>
                        @endif
                        @if($finalList->approved_by)
                            <div class="mb-3">
                                <strong>Approved By:</strong> {{ $finalList->approvedBy ? $finalList->approvedBy->name : 'N/A' }}
                            </div>
                            <div class="mb-3">
                                <strong>Approved At:</strong> {{ $finalList->approved_at->format('M d, Y g:i A') }}
                            </div>
                        @endif
                        @if($finalList->rejection_reason)
                            <div class="mb-3">
                                <strong>Rejection Reason:</strong> {{ $finalList->rejection_reason }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end mb-4">
                    @if($finalList->status === 'pending')
                        <button type="button" class="btn btn-primary me-2" onclick="showApproveModal()">
                            Approve
                        </button>
                        <button type="button" class="btn btn-danger" onclick="rejectList({{ $finalList->id }})">
                            Reject
                        </button>
                    @endif
                    @if($finalList->status === 'draft')
                        <a href="{{ route('superadmin.auditions.final-lists.edit', $finalList) }}" class="btn btn-primary me-2">
                            Edit List
                        </a>
                    @endif
                    @if($finalList->status === 'approved')
                        <a href="{{ route('superadmin.auditions.final-lists.export-pdf', $finalList) }}" class="btn btn-primary">
                            Export PDF
                        </a>
                    @endif
                </div>

                <!-- Students List -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">Qualified Students ({{ $finalList->items->count() }})</h6>
                    @if($finalList->items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-items-center">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Year & Course</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Institute</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Gender</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($finalList->items as $item)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $loop->iteration }}</p>
                                        </td>
                                        <td>
                                            <div class="d-flex px-2 py-1">
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{ $item->auditionRegistration->user->name ?? 'N/A' }}</h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $item->auditionRegistration->user->email ?? 'N/A' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $item->auditionRegistration->year_level ?? 'N/A' }} - {{ $item->auditionRegistration->program ?? 'N/A' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $item->auditionRegistration->institute ?? 'N/A' }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ ucfirst($item->auditionRegistration->gender ?? 'N/A') }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs text-secondary mb-0">{{ $item->notes ?: 'No notes' }}</p>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <div class="d-flex align-items-center">
                                <i class="material-icons me-2">warning</i>
                                <span>No students in this list.</span>
                            </div>
                        </div>
                    @endif

            </div>
        </div>
    </div>
</div>

<style>
.table th {
    border-top: none;
    font-size: 0.75rem;
}

.table td {
    vertical-align: middle;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
}

.material-icons {
    font-size: 1rem;
}

.alert {
    border-radius: 0.375rem;
}

.alert-warning {
    background-color: #fff3cd;
    border-color: #ffeaa7;
    color: #856404;
}
</style>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="approveModalLabel">
                    Confirm Approval
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <span class="text-warning" style="font-size: 3rem;">⚠️</span>
                </div>
                <h6 class="text-center mb-3">Lock and Submit Approve List?</h6>
                <p class="text-center text-muted">
                    This action will lock the final list and mark it as approved. 
                    Once approved, the list cannot be modified.
                </p>
                <div class="alert alert-info">
                    <strong>Note:</strong> This action is irreversible. Please review the list carefully before proceeding.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <form action="{{ route('superadmin.auditions.final-lists.approve', $finalList) }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Lock and Approve
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showApproveModal() {
    const modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}

function rejectList(listId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason !== null) {
        // Create a form and submit it
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/superadmin/auditions/final-lists/${listId}/reject`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'rejection_reason';
        reasonInput.value = reason;
        
        form.appendChild(csrfToken);
        form.appendChild(reasonInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection 