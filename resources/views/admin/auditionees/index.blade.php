@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Auditionee Records</h6>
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
                    <a href="{{ route('admin.auditionees.create') }}" class="btn btn-primary">Add Auditionee</a>
                </div>
                
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Email</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Program</th>                  
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Year Level</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Institute</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Gender</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($auditionees as $auditionee)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td><h6 class="mb-0 text-sm">{{ $auditionee->user->name ?? 'N/A' }}</h6></td>
                                    <td>{{ $auditionee->user->email ?? 'N/A' }}</td>
                                    <td>{{ $auditionee->program ?? 'N/A' }}</td>

                                    
                                    <td>{{ $auditionee->year_level }}</td>
                                    <td>{{ $auditionee->institute ?? 'N/A' }}</td>
                                    <td>{{ ucfirst($auditionee->gender ?? 'N/A') }}</td>
                                    <td>
                                        @php
                                            $statusClass = match($auditionee->status) {
                                                'pending' => 'bg-gradient-warning',
                                                'approved' => 'bg-gradient-success',
                                                'rejected' => 'bg-gradient-danger',
                                                default => 'bg-gradient-secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-sm {{ $statusClass }}">
{{ $auditionee->status === 'registered' ? 'Pending' : ucfirst($auditionee->status) }}
                                        </span>
                                    </td>
                                    <td>
    <a href="{{ route('admin.auditionees.show', $auditionee->id) }}" class="btn btn-sm btn-info">View</a>
    <a href="{{ route('admin.auditionees.edit', $auditionee->id) }}" class="btn btn-sm btn-warning">Edit</a>
<a href="{{ route('admin.auditionees.evaluate', $auditionee->id) }}" class="btn btn-sm btn-success">Evaluate</a>


    <form action="{{ route('admin.auditionees.destroy', $auditionee->id) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this auditionee record?')">Delete</button>
    </form>
</td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-secondary text-sm">No Auditionee Records Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($auditionees->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $auditionees->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 