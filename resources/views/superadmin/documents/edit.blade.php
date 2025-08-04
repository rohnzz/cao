@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Edit Document</h6>
                </div>
            </div>
            <div class="card-body px-0 pb-2">
                <div class="container-fluid">
                    <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Document Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $document->name) }}" required>
                            @error('name')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Document Type</label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="iso" {{ old('type', $document->type) == 'iso' ? 'selected' : '' }}>ISO Standard</option>
                                <option value="audit" {{ old('type', $document->type) == 'audit' ? 'selected' : '' }}>Audit Report</option>
                                <option value="misc" {{ old('type', $document->type) == 'misc' ? 'selected' : '' }}>Miscellaneous</option>
                            </select>
                            @error('type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $document->description) }}</textarea>
                            @error('description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">PDF File (Leave empty to keep current file)</label>
                            <input type="file" name="file" id="file" class="form-control" accept="application/pdf">
                            @if($document->file_path)
                                <small class="text-muted">Current file: 
                                    @if(filter_var($document->file_path, FILTER_VALIDATE_URL))
                                        <a href="{{ $document->file_path }}" target="_blank">View Current File</a>
                                    @else
                                        <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank">View Current File</a>
                                    @endif
                                </small>
                            @endif
                            @error('file')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('documents.index') }}" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Document</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Simple file input styling */
input[type="file"] {
    padding: 0.375rem 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    background-color: #fff;
}

input[type="file"]::-webkit-file-upload-button {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    margin-right: 10px;
    transition: none !important;
    cursor: pointer;
}

input[type="file"]::-webkit-file-upload-button:hover {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    transform: none !important;
    box-shadow: none !important;
}

input[type="file"]::-webkit-file-upload-button:active {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    transform: none !important;
    box-shadow: none !important;
}

input[type="file"]::file-selector-button {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    margin-right: 10px;
    transition: none !important;
    cursor: pointer;
}

input[type="file"]::file-selector-button:hover {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    transform: none !important;
    box-shadow: none !important;
}

input[type="file"]::file-selector-button:active {
    background: #6c757d !important;
    color: white !important;
    border: none !important;
    transform: none !important;
    box-shadow: none !important;
}
</style>
@endsection 