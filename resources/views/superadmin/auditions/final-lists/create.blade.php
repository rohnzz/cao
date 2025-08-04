@extends('layouts.app')
@section('page-content')
<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="shadow-primary border-radius-lg pt-4 pb-3" style="background: linear-gradient(195deg, #42a5f5, #1e88e5);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-white text-capitalize ps-3">Create Final List</h6>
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
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('superadmin.auditions.final-lists.store') }}">
                    @csrf
                    
                    <!-- List Information -->
                    <div class="mb-4">
                        <h6 class="text-uppercase text-secondary font-weight-bolder mb-3">List Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">List Name</label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                                    @error('name')
                                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="list_date" class="form-label">List Date</label>
                                    <div class="input-group">
                                        <input type="date" name="list_date" id="list_date" class="form-control" value="{{ old('list_date', date('Y-m-d')) }}">
                                        <span class="input-group-text">
                                        </span>
                                    </div>
                                    @error('list_date')
                                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Qualified Students Selection -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <h6 class="text-uppercase text-secondary font-weight-bolder mb-0">Select Qualified Students</h6>
                                <div class="ms-2 position-relative">
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllStudents()">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">
                                    Clear All
                                </button>
                            </div>
                        </div>

                        @if($qualifiedStudents->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-items-center">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">
                                                <div class="form-check">
                                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                                    <label class="form-check-label" for="selectAll"></label>
                                                </div>
                                            </th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Year & Course</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Institute</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Gender</th>
                                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($qualifiedStudents as $student)
                                        <tr class="student-row" data-student-id="{{ $student->id }}">
                                            <td>
                                                <div class="form-check">
                                                    <input type="checkbox" name="selected_students[]" value="{{ $student->id }}" 
                                                           class="form-check-input student-checkbox" id="student_{{ $student->id }}">
                                                    <label class="form-check-label" for="student_{{ $student->id }}"></label>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $student->name }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $student->email }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $student->year_level }} - {{ $student->course }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ $student->institute }}</p>
                                            </td>
                                            <td>
                                                <p class="text-xs font-weight-bold mb-0">{{ ucfirst($student->gender) }}</p>
                                            </td>
                                            <td>
                                                <input type="text" name="notes[{{ $student->id }}]" 
                                                       class="form-control form-control-sm" 
                                                       placeholder="Optional notes" 
                                                       style="max-width: 150px;">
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
                                    <span>No qualified students available. Students need both approved submissions and evaluations to appear here.</span>
                                </div>
                            </div>
                        @endif
                        @error('selected_students')
                            <p class="text-danger text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('superadmin.auditions.final-lists.index') }}" class="btn btn-secondary me-2">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitButton">
                            Create List
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.student-row:hover {
    background-color: rgba(33, 150, 243, 0.05);
}

.form-check-input:checked {
    background-color: #2196F3;
    border-color: #2196F3;
}

.form-check-input:indeterminate {
    background-color: #2196F3;
    border-color: #2196F3;
}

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

.form-group {
    margin-bottom: 1rem;
}

.form-label {
    font-weight: 600;
    color: #344767;
    margin-bottom: 0.5rem;
}

.form-control {
    border: 1px solid #d2d6da;
    border-radius: 0.375rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    border-color: #2196F3;
    box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
}

.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #d2d6da;
    border-left: none;
    color: #6c757d;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
}

.input-group-text:hover {
    background-color: #e9ecef;
}

.input-group .form-control {
    border-right: none;
}

.input-group .form-control:focus + .input-group-text {
    border-color: #2196F3;
    background-color: #e3f2fd;
}

input[type="date"] {
    cursor: pointer;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    background: transparent;
    bottom: 0;
    color: transparent;
    cursor: pointer;
    height: auto;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    width: auto;
}

.input-group {
    position: relative;
}

.input-group .form-control[type="date"] {
    position: relative;
    z-index: 1;
}

.input-group-text {
    position: relative;
    z-index: 2;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Make date field more interactive
    const dateInput = document.getElementById('list_date');
    const dateIcon = dateInput.nextElementSibling;
    
    if (dateInput && dateIcon) {
        // Make the icon clickable to open date picker
        dateIcon.addEventListener('click', function() {
            dateInput.focus();
            dateInput.showPicker();
        });
        
        // Add visual feedback when hovering over the input group
        const inputGroup = dateInput.closest('.input-group');
        inputGroup.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 0 0 0.2rem rgba(33, 150, 243, 0.25)';
        });
        
        inputGroup.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    }

    // Select all functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    const submitButton = document.getElementById('submitButton');

    if (selectAllCheckbox && studentCheckboxes.length > 0) {
        selectAllCheckbox.addEventListener('change', function() {
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateButtonText();
        });

        studentCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateSelectAllState();
                updateButtonText();
            });
        });
    }

    function updateSelectAllState() {
        const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
        const totalCount = studentCheckboxes.length;
        
        if (checkedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedCount === totalCount) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }

    function updateButtonText() {
        const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
        if (checkedCount === 0) {
            submitButton.innerHTML = 'Create List';
        } else {
            submitButton.innerHTML = `Create List (${checkedCount} students)`;
        }
    }

    function selectAllStudents() {
        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        selectAllCheckbox.checked = true;
        selectAllCheckbox.indeterminate = false;
        updateButtonText();
    }

    function clearSelection() {
        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        selectAllCheckbox.checked = false;
        selectAllCheckbox.indeterminate = false;
        updateButtonText();
    }

    // Make functions globally available
    window.selectAllStudents = selectAllStudents;
    window.clearSelection = clearSelection;

    // Initialize
    updateButtonText();
});
</script>
@endsection 