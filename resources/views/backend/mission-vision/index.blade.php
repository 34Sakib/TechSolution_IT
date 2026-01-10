@extends('backend.layouts.master')

@section('title', 'Mission & Vision Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- bs-custom-file-input CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.css">

<style>
    .action-btns {
        display: flex;
        gap: 5px;
    }
    
    .action-btns .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
    }
    
    .btn-view {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    
    .btn-view:hover {
        background-color: #138496;
        border-color: #117a8b;
        color: white;
    }
    
    .btn-edit {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }
    
    .btn-edit:hover {
        background-color: #e0a800;
        border-color: #d39e00;
        color: #212529;
    }
    
    .btn-delete {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .btn-delete:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
    }
    
    .img-thumbnail {
        max-height: 100px;
        object-fit: cover;
    }

    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 40px;
        margin-left: -50%;
        margin-top: -25px;
        padding-top: 20px;
        text-align: center;
        font-size: 1.2em;
    }

    #iconPreview img {
        max-height: 100px;
        display: block;
        margin-top: 10px;
    }

    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }

    .btn + .btn {
        margin-left: 5px;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Mission & Vision Management</h4>
            <button type="button" class="btn btn-primary" id="addMissionVisionBtn">
                <i class="fas fa-plus"></i> Add New
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="missionVisionTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="missionVisionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="missionVisionModalLabel">Add New Mission/Vision</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="missionVisionForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="missionVisionId" name="id">

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6">
                            <label>Type *</label>
                            <select class="form-control mb-3" id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="mission">Mission</option>
                                <option value="vision">Vision</option>
                            </select>

                            <label class="mt-3">Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>

                            <div class="form-group">
                                <label for="icon">Icon *</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i id="iconPreview" class="fas fa-icons"></i></span>
                                    <input type="text" class="form-control" id="icon" name="icon" placeholder="Enter Font Awesome icon class (e.g., fas fa-cog)" required>
                                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#iconPickerModal">
                                        <i class="fas fa-icons"></i> Pick Icon
                                    </button>
                                </div>
                                <small class="form-text text-muted">Enter a Font Awesome icon class or use the icon picker</small>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Save Changes</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select an Icon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <input type="text" id="iconSearch" class="form-control mb-3" placeholder="Search icons...">
                        <div class="list-group" id="iconCategories" style="max-height: 400px; overflow-y: auto;">
                            <a href="#" class="list-group-item list-group-item-action active" data-category="all">All Icons</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="solid">Solid</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="regular">Regular</a>
                            <a href="#" class="list-group-item list-group-item-action" data-category="brands">Brands</a>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div id="iconContainer" class="row g-3" style="max-height: 500px; overflow-y: auto;">
                            <!-- Icons will be loaded here via JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewMissionVisionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title">View Mission/Vision</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="viewContent"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header"><h5>Confirm Delete</h5></div>
            <div class="modal-body">Are you sure you want to delete this item?</div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>

<!-- Custom JS -->
<script src="{{ asset('backend/js/mission.js') }}"></script>

@endpush
