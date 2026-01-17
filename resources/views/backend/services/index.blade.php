@extends('backend.layouts.master')

@section('title', 'Services Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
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
    #iconPreview i { 
        font-size: 36px; 
        transition: transform 0.2s;
    }
    .icon-option {
        padding: 10px;
        text-align: center;
        cursor: pointer;
        border-radius: 4px;
        transition: all 0.2s;
    }
    .icon-option:hover {
        background-color: #f8f9fa;
        transform: scale(1.1);
    }
    .icon-option i {
        display: block;
        margin: 0 auto 5px;
    }
    .icon-option div {
        font-size: 12px;
        color: #6c757d;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Services Management</h4>
            <button type="button" class="btn btn-primary" id="addServiceBtn">
                <i class="fas fa-plus"></i> Add New Service
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="servicesTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="serviceModalLabel">Add New Service</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="serviceForm">
                @csrf
                <input type="hidden" id="formMethod" value="POST">
                <input type="hidden" id="serviceId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label>Title *</label>
                            <input type="text" id="title" name="title" class="form-control" required>

                            <label class="mt-3">Description *</label>
                            <textarea id="description" name="description" class="form-control" rows="4" required></textarea>

                            <label class="mt-3">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" value="0" min="0">

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Icon *</label>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" id="icon" name="icon" placeholder="e.g., fas fa-cog" value="">
                                <button class="btn btn-outline-secondary" type="button" id="iconPickerBtn" data-bs-toggle="tooltip" title="Pick an icon">
                                    <i class="fas fa-icons"></i>
                                </button>
                            </div>
                            <small class="text-muted">Enter Font Awesome icon class (e.g., fas fa-cog) or use the icon picker</small>
                            
                            <div class="mt-2" id="iconPreview">
                                <div class="text-muted">No icon selected</div>
                            </div>
                            
                            <!-- Icon Picker Modal -->
                            <div class="modal fade" id="iconPickerModal" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Select an Icon</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <!-- Common Icons -->
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-cog"><i class="fas fa-cog fa-2x mb-1"></i><div>Cog</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-tools"><i class="fas fa-tools fa-2x mb-1"></i><div>Tools</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-code"><i class="fas fa-code fa-2x mb-1"></i><div>Code</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-cubes"><i class="fas fa-cubes fa-2x mb-1"></i><div>Cubes</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-lightbulb"><i class="fas fa-lightbulb fa-2x mb-1"></i><div>Lightbulb</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-rocket"><i class="fas fa-rocket fa-2x mb-1"></i><div>Rocket</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-users"><i class="fas fa-users fa-2x mb-1"></i><div>Users</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-chart-line"><i class="fas fa-chart-line fa-2x mb-1"></i><div>Chart</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-server"><i class="fas fa-server fa-2x mb-1"></i><div>Server</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-database"><i class="fas fa-database fa-2x mb-1"></i><div>Database</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-cloud"><i class="fas fa-cloud fa-2x mb-1"></i><div>Cloud</div></div>
                                                </div>
                                                <div class="col-6 col-md-3 mb-3">
                                                    <div class="icon-option" data-icon="fas fa-shield-alt"><i class="fas fa-shield-alt fa-2x mb-1"></i><div>Shield</div></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewModalLabel">View Service</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewServiceContent"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5>Confirm Delete</h5></div>
            <div class="modal-body">Are you sure you want to delete this service?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Custom JS for Services Management -->
<script src="{{ asset('backend/js/services.js') }}"></script>

@endpush
