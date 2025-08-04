@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Qualified Lists</h6>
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
                    <a href="{{ route('qualified-lists.create') }}" class="btn btn-primary">Create List</a>
                </div>
                
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">List Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Date</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Students</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Submitted By</th>
                                <th class="text-secondary opacity-7"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($qualifiedLists as $list)
                            <tr>
                                <td>
                                    <div class="d-flex px-2 py-1">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $list->name }}</h6>
                                            @if($list->description)
                                                <p class="text-xs text-secondary mb-0">{{ Str::limit($list->description, 50) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">
                                        {{ $list->created_at->format('M d, Y') }}
                                    </p>
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">{{ $list->student_count }} students</p>
                                </td>
                                <td>
                                    {!! $list->status_badge !!}
                                </td>
                                <td>
                                    <p class="text-xs font-weight-bold mb-0">
                                        {{ $list->submittedBy ? $list->submittedBy->name : 'N/A' }}
                                    </p>
                                </td>
                                <td>
                                    <a href="{{ route('qualified-lists.show', $list) }}" class="btn btn-sm btn-info">View</a>
                                    @if($list->status === 'draft')
                                        <a href="{{ route('qualified-lists.edit', $list) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('qualified-lists.destroy', $list) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this list?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="text-sm text-secondary mb-0">No qualified lists found.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($qualifiedLists->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $qualifiedLists->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 