@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <h6 class="text-white text-capitalize ps-3">Documents</h6>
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
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal">
                        Upload Document
                    </button>
                </div>
                <div class="table-responsive p-0">
                    <table class="table align-items-center justify-content-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-3">No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Name</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Type</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">File</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $doc)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td><h6 class="mb-0 text-sm">{{ $doc->name }}</h6></td>
                                    <td>{{ $doc->type == 'iso' ? 'ISO Standard' : ($doc->type == 'audit' ? 'Audit Report' : ($doc->type == 'misc' ? 'Miscellaneous' : 'N/A')) }}</td>
                                    <td>
                                        @if($doc->file_path)
                                            <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-info">Download</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editDocument({{ $doc->id }}, '{{ $doc->name }}', '{{ $doc->type }}', '{{ $doc->description }}')">Edit</button>
                                        <form action="{{ route('documents.destroy', $doc) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary text-sm">No Documents Available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" aria-labelledby="uploadDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadDocumentModalLabel">Upload Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Document Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Document Type</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="iso" {{ old('type') == 'iso' ? 'selected' : '' }}>ISO Standard</option>
                            <option value="audit" {{ old('type') == 'audit' ? 'selected' : '' }}>Audit Report</option>
                            <option value="misc" {{ old('type') == 'misc' ? 'selected' : '' }}>Miscellaneous</option>
                        </select>
                        @error('type')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">PDF File</label>
                        <input type="file" name="file" id="file" class="form-control" accept="application/pdf" required>
                        @error('file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload Document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Document Modal -->
<div class="modal fade" id="editDocumentModal" tabindex="-1" aria-labelledby="editDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDocumentModalLabel">Edit Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDocumentForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Document Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="edit_type" class="form-label">Document Type</label>
                        <select name="type" id="edit_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="iso">ISO Standard</option>
                            <option value="audit">Audit Report</option>
                            <option value="misc">Miscellaneous</option>
                        </select>
                        @error('type')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="edit_file" class="form-label">PDF File (Leave empty to keep current file)</label>
                        <input type="file" name="file" id="edit_file" class="form-control" accept="application/pdf">
                        <small class="text-muted" id="current-file-info"></small>
                        @error('file')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Document</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editDocument(id, name, type, description) {
    // Set the form action
    document.getElementById('editDocumentForm').action = '{{ route("documents.index") }}/' + id;
    
    // Fill the form fields
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_description').value = description || '';
    
    // Show current file info (you can enhance this to show actual file link)
    document.getElementById('current-file-info').textContent = 'Current file will be preserved if no new file is selected.';
    
    // Show the modal
    new bootstrap.Modal(document.getElementById('editDocumentModal')).show();
}
</script>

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