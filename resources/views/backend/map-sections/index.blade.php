@extends('backend.layouts.master')

@section('title', 'Map Sections Management')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Animate CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<style>
    .dataTables_wrapper .dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        margin-left: -50%;
        margin-top: -25px;
        text-align: center;
        background: rgba(255,255,255,0.9);
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 15px;
        font-size: 1.2rem;
    }
    .badge-status {
        font-size: 0.85rem;
        padding: 0.35em 0.6em;
    }
    .modal-header.bg-primary, .modal-header.bg-info {
        color: #fff;
    }
    .form-label {
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="fas fa-map-marked-alt text-primary me-2"></i>Map Sections Management</h4>
            @if(auth()->user()->can('map_section_create'))
            <button type="button" class="btn btn-primary" id="addMapSectionBtn">
                <i class="fas fa-plus me-2"></i>Add Map Section
            </button>
            @endif
        </div>

        <div class="card">
            <div class="card-body">
                <table id="mapSectionsTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Address</th>
                            <th>Coordinates</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Map Section Modal -->
<div class="modal fade" id="mapSectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="mapSectionModalLabel">Add Map Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="mapSectionForm">
                @csrf
                <input type="hidden" id="map_section_id" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" class="form-control" id="country" name="country">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Street Address</label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="state" class="form-label">State/Province</label>
                            <input type="text" class="form-control" id="state" name="state">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" class="form-control" id="postal_code" name="postal_code">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude</label>
                            <input type="number" step="any" class="form-control" id="latitude" name="latitude">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude</label>
                            <input type="number" step="any" class="form-control" id="longitude" name="longitude">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="map_embed_url" class="form-label">Map Embed URL</label>
                            <input type="url" class="form-control" id="map_embed_url" name="map_embed_url">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="directions_url" class="form-label">Directions URL</label>
                            <input type="url" class="form-control" id="directions_url" name="directions_url">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="street_view_url" class="form-label">Street View URL</label>
                            <input type="url" class="form-control" id="street_view_url" name="street_view_url">
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Map Section Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Map Section Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this map section?</p>
                <p class="text-muted small mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-2"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
$(document).ready(function() {
    const mapModal = new bootstrap.Modal(document.getElementById('mapSectionModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    let isEditing = false;
    let currentId = null;

    const table = $('#mapSectionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.map-sections.index") }}',
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'address', name: 'address'},
            {data: 'coordinates', name: 'coordinates', orderable: false, searchable: false},
            {data: 'status', name: 'is_active', orderable: false, searchable: false, render: data => data ? '<span class="badge bg-success badge-status">Active</span>' : '<span class="badge bg-secondary badge-status">Inactive</span>'},
            {data: 'sort_order', name: 'sort_order'},
            {data: 'action', orderable: false, searchable: false},
        ],
        order: [[1, 'asc']],
    });

    $('#addMapSectionBtn').click(() => {
        isEditing = false;
        currentId = null;
        $('#mapSectionForm')[0].reset();
        $('#mapSectionModalLabel').text('Add Map Section');
        $('#submitBtn').html('<i class="fas fa-save me-2"></i>Save');
        mapModal.show();
    });

    $('#mapSectionForm').submit(function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const url = isEditing ? `/admin/map-sections/${currentId}` : '{{ route("admin.map-sections.store") }}';
        
        // Always use POST with _method override for FormData compatibility
        if(isEditing) {
            formData.append('_method', 'PUT');
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => $('#submitBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Saving...'),
            success: (res) => {
                mapModal.hide();
                table.ajax.reload();
                toastr.success(res.success);
            },
            error: function(xhr){
                if(xhr.status===422){
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                    const errors = xhr.responseJSON.errors;
                    $.each(errors,function(k,msg){
                        $(`[name="${k}"]`).addClass('is-invalid').after(`<div class="invalid-feedback">${msg[0]}</div>`);
                    });
                } else toastr.error('Something went wrong.');
            },
            complete: () => $('#submitBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i>Save')
        });
    });

    $(document).on('click','.edit-btn', function(){
        isEditing = true;
        currentId = $(this).data('id');
        $('#mapSectionModalLabel').text('Edit Map Section');
        $('#submitBtn').html('<i class="fas fa-save me-2"></i>Update');
        $.get(`/admin/map-sections/${currentId}/edit`, res => {
            const data = res.data || {};
            $('#title').val(data.title || '');
            $('#description').val(data.description || '');
            $('#address').val(data.address || '');
            $('#city').val(data.city || '');
            $('#state').val(data.state || '');
            $('#postal_code').val(data.postal_code || '');
            $('#country').val(data.country || '');
            $('#latitude').val(data.latitude || '');
            $('#longitude').val(data.longitude || '');
            $('#map_embed_url').val(data.map_embed_url || '');
            $('#directions_url').val(data.directions_url || '');
            $('#street_view_url').val(data.street_view_url || '');
            $('#sort_order').val(data.sort_order || 0);
            $('#is_active').prop('checked', data.is_active || false);
            mapModal.show();
        });
    });

    $(document).on('click','.view-btn', function(){
        const id = $(this).data('id');
        $.get(`/admin/map-sections/${id}`, res => {
            const data = res.data || {};
            let html = `<div class="row">
                <div class="col-md-6"><h6 class="text-muted">Info</h6>
                    <p><strong>Title:</strong> ${data.title || 'N/A'}</p>
                    <p><strong>Description:</strong> ${data.description || 'N/A'}</p>
                    <p><strong>Status:</strong> ${data.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}</p>
                    <p><strong>Sort Order:</strong> ${data.sort_order || 0}</p>
                </div>
                <div class="col-md-6"><h6 class="text-muted">Address</h6>
                    <p><strong>Street:</strong> ${data.address || 'N/A'}</p>
                    <p><strong>City:</strong> ${data.city || 'N/A'}</p>
                    <p><strong>State:</strong> ${data.state || 'N/A'}</p>
                    <p><strong>Postal Code:</strong> ${data.postal_code || 'N/A'}</p>
                    <p><strong>Country:</strong> ${data.country || 'N/A'}</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6"><h6 class="text-muted">Coordinates</h6>
                    <p><strong>Latitude:</strong> ${data.latitude || 'N/A'}</p>
                    <p><strong>Longitude:</strong> ${data.longitude || 'N/A'}</p>
                </div>
                <div class="col-md-6"><h6 class="text-muted">Map URLs</h6>
                    <p><strong>Embed:</strong> ${data.map_embed_url ? `<a href="${data.map_embed_url}" target="_blank">View</a>`:'N/A'}</p>
                    <p><strong>Directions:</strong> ${data.directions_url ? `<a href="${data.directions_url}" target="_blank">Get Directions</a>`:'N/A'}</p>
                    <p><strong>Street View:</strong> ${data.street_view_url ? `<a href="${data.street_view_url}" target="_blank">View</a>`:'N/A'}</p>
                </div>
            </div>`;
            $('#viewContent').html(html);
            viewModal.show();
        });
    });

    $(document).on('click','.delete-btn', function(){
        const id = $(this).data('id');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        
        // Show the delete confirmation modal
        deleteModal.show();
        
        // Handle the confirm delete button click
        $('#confirmDeleteBtn').off('click').on('click', function() {
            $.ajax({
                url: `/admin/map-sections/${id}`,
                type: 'DELETE',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                beforeSend: function() {
                    $('#confirmDeleteBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Deleting...');
                },
                success: function(res){ 
                    deleteModal.hide();
                    table.ajax.reload(); 
                    toastr.success(res.success); 
                },
                error: function(){ 
                    deleteModal.hide();
                    toastr.error('Failed to delete map section.'); 
                },
                complete: function() {
                    $('#confirmDeleteBtn').prop('disabled', false).html('<i class="fas fa-trash me-2"></i>Delete');
                }
            });
        });
    });
});
</script>
@endpush
