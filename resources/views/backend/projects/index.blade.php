@extends('backend.layouts.master')

@section('title', 'Projects')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<style>
    /* Table container styles */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    /* Ensure table takes full width and doesn't wrap */
    #projectsTable {
        width: 100% !important;
        margin: 0;
        white-space: nowrap;
    }
    
    /* Table header and cell styles */
    .table th, .table td {
        white-space: nowrap;
        vertical-align: middle;
    }
    
    /* Search and filter styles */
    .dataTables_wrapper .dataTables_filter input {
        border-radius: 10px;
        padding: 6px 10px;
        margin-bottom: 10px;
    }
    .table thead th {
        background-color: #f8f9fa;
        white-space: nowrap;
    }
    .btn-group .btn {
        border-radius: 8px !important;
        margin: 2px;
        position: relative;
        z-index: 1;
    }
    
    /* Ensure action buttons are visible on mobile */
    @media (max-width: 768px) {
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.25em 0.5em;
        }
        
        .btn-group {
            position: static;
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            -ms-overflow-style: -ms-autohiding-scrollbar;
            padding: 5px 0;
        }
        
        .btn-group .btn {
            margin: 0 2px;
            flex: 0 0 auto;
            white-space: nowrap;
        }
        
        /* Ensure dropdown menus are fully visible */
        .dropdown-menu {
            position: absolute;
            z-index: 1050;
            right: 0;
            left: auto;
        }
    }
    .progress {
        background-color: #e9ecef;
        border-radius: 10px;
        min-width: 80px;
    }
    .select2-container--bootstrap-5 .select2-selection--multiple {
        height: auto;
        min-height: 38px;
        padding: 5px;
    }
    /* Responsive table styles */
    @media (max-width: 768px) {
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            text-align: left;
            margin-bottom: 10px;
        }
        .dataTables_wrapper .dataTables_filter input {
            width: 100% !important;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .btn-group .btn {
            margin: 2px 0;
            width: 100%;
        }
    }
    /* Ensure table cells don't wrap and add ellipsis for long text */
    .table td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }
</style>
@endpush

@section('content')

<div class="main-content">
    <div class="content">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Projects</h1>
            @can('project-create')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                <i class="fas fa-plus"></i> Add New Project
            </button>
            @endcan
        </div>

        <div class="table-responsive">
            <table id="projectsTable" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th data-priority="1">#</th>
                        <th data-priority="1">Project Name</th>
                        <th data-priority="2">Client</th>
                        <th data-priority="3">Status</th>
                        <th data-priority="4">Progress</th>
                        <th data-priority="5">Due Date</th>
                        <th data-priority="6">Budget</th>
                        <th data-priority="1" class="text-center">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Create Project Modal -->
<div class="modal fade" id="createProjectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createProjectForm" action="{{ route('admin.projects.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="project_name" id="project_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="client" class="form-label">Client <span class="text-danger">*</span></label>
                            <input type="text" name="client" id="client" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="not_started">Not Started</option>
                                <option value="in_progress">In Progress</option>
                                <option value="on_hold">On Hold</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="progress" class="form-label">Progress <span class="text-danger">*</span></label>
                            <input type="number" name="progress" id="progress" class="form-control" min="0" max="100" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="due_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="budget" class="form-label">Budget <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="budget" id="budget" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Team Members <span class="text-danger">*</span></label>
                        <select name="team_members[]" class="form-control select2" multiple required>
                            @foreach($teamMembers as $member)
                                <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit, View, Delete Modals for each project -->
@foreach($projects ?? [] as $project)
<div class="modal fade" id="viewProjectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $project->project_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Client:</strong> {{ $project->client }}</p>
                <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</p>
                <p><strong>Due Date:</strong> {{ $project->due_date->format('F d, Y') }}</p>
                <p><strong>Budget:</strong> ${{ number_format($project->budget, 2) }}</p>
                <p><strong>Description:</strong> {{ $project->description ?? 'No description' }}</p>
                <p><strong>Progress:</strong></p>
                <div class="progress mb-2">
                    <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%;">{{ $project->progress }}%</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editProjectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <input type="text" name="project_name" class="form-control" value="{{ $project->project_name }}" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="client" class="form-control" value="{{ $project->client }}" required>
                        </div>
                    </div>
                    <textarea name="description" class="form-control mb-2">{{ $project->description }}</textarea>
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <select name="status" class="form-control">
                                <option value="not_started" {{ $project->status=='not_started'?'selected':'' }}>Not Started</option>
                                <option value="in_progress" {{ $project->status=='in_progress'?'selected':'' }}>In Progress</option>
                                <option value="on_hold" {{ $project->status=='on_hold'?'selected':'' }}>On Hold</option>
                                <option value="completed" {{ $project->status=='completed'?'selected':'' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" name="progress" class="form-control" value="{{ $project->progress }}" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <input type="date" name="due_date" class="form-control" value="{{ $project->due_date->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mb-2">
                        <input type="number" name="budget" class="form-control" value="{{ $project->budget }}" step="0.01" min="0">
                    </div>
                    <div class="mb-2">
                        <select name="team_members[]" class="form-control select2-edit" multiple>
                            @foreach($teamMembers as $member)
                                <option value="{{ $member->id }}" {{ $project->users->contains($member->id)?'selected':'' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteProjectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Are you sure you want to delete this project?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm{{ $project->id }}" action="{{ route('admin.projects.destroy', $project->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger" onclick="deleteProject({{ $project->id }})">Delete Project</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- DataTables Responsive -->
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Pass PHP variables to JavaScript -->
@if (session('success'))
    <script>
        window.successMessage = '{{ session('success') }}';
    </script>
@endif

@if (session('error'))
    <script>
        window.errorMessage = '{{ session('error') }}';
    </script>
@endif

<!-- Set the DataTable AJAX URL -->
<script>
    $(document).ready(function() {
        $('#projectsTable').data('url', '{{ route("admin.projects.index") }}');
    });
</script>

<!-- Custom JS -->
<script src="{{ asset('backend/js/project.js') }}"></script>
@endpush
