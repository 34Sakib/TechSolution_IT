@extends('backend.layouts.master')

@section('title', 'Stats Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Stats Management</h4>
            <button type="button" class="btn btn-primary" id="addStatBtn">
                <i class="fas fa-plus"></i> Add New Stat
            </button>
        </div>

        <!-- DataTable -->
        <div class="card">
            <div class="card-body">
                <table id="statsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Count</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th width="120" class="text-center">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="statModal" tabindex="-1" aria-labelledby="statModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="statModalLabel">Add New Stat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="statForm">
                @csrf
                <input type="hidden" id="formMethod" value="POST">
                <input type="hidden" id="stat_id" name="id">
                <div class="modal-body">
                    <label>Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required>

                    <label class="mt-3">Icon (Font Awesome)</label>
                    <input type="text" id="icon" name="icon" class="form-control" placeholder="e.g. fas fa-users">

                    <label class="mt-3">Count *</label>
                    <input type="number" id="count" name="count" class="form-control" required min="0">

                    <label class="mt-3">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" value="0">

                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                        <label class="form-check-label" for="is_active">Active</label>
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

<!-- View Stat Modal -->
<div class="modal fade" id="viewStatModal" tabindex="-1" aria-labelledby="viewStatModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="viewStatModalLabel">View Stat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewStatContent"></div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5>Confirm Delete</h5></div>
            <div class="modal-body">Are you sure you want to delete this stat?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Set the DataTable AJAX URLs first -->
<script>
    window.statsDataTableUrl = '{{ route("admin.stats.index") }}';
    window.statsStoreUrl = '{{ route("admin.stats.store") }}';
</script>

<!-- Load required libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Load Bootstrap JS (required for modals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Load Stats JS after all dependencies are loaded -->
<script src="{{ asset('backend/js/stats.js') }}"></script>
@endpush
