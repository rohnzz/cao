@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Edit Qualified List</h6>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                <form method="POST" action="{{ route('qualified-lists.update', $qualifiedList) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- List Information -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">List Information</h6>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="input-group input-group-outline mb-3">
                                    <label class="form-label">List Name *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $qualifiedList->name) }}" required>
                                </div>
                                @error('name')
                                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                        <div class="input-group input-group-outline mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $qualifiedList->description) }}</textarea>
                        </div>
                        @error('description')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Current Students -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">Current Students in List</h6>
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

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('qualified-lists.show', $qualifiedList) }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="material-icons">update</i> Update List
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 