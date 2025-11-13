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

                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="icon" class="form-label">Icon</label>
                                <select class="form-select" id="icon" name="icon" required>
                                    <option value="">Select an icon</option>
                                    <option value="fas fa-home">Home</option>
                                    <option value="fas fa-cog">Settings</option>
                                    <option value="fas fa-envelope">Email</option>
                                    <option value="fas fa-phone">Phone</option>
                                    <option value="fas fa-laptop">Laptop</option>
                                    <option value="fas fa-mobile-alt">Mobile</option>
                                    <option value="fas fa-server">Server</option>
                                    <option value="fas fa-database">Database</option>
                                    <option value="fas fa-code">Code</option>
                                    <option value="fas fa-globe">Globe</option>
                                    <option value="fas fa-cloud">Cloud</option>
                                    <option value="fas fa-shield-alt">Shield</option>
                                    <option value="fas fa-chart-line">Chart</option>
                                    <option value="fas fa-users">Users</option>
                                    <option value="fas fa-tools">Tools</option>
                                </select>
                                <div class="mt-2" id="iconPreview">
                                    <div class="text-muted">No icon selected</div>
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
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    const serviceModal = new bootstrap.Modal(document.getElementById('serviceModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    let deleteId = null;
    
    // Initialize Select2 for icon selection
    const $iconSelect = $('#icon').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select an icon',
        allowClear: true,
        width: '100%',
        templateResult: function(icon) {
            if (!icon.id) return icon.text;
            return $('<span><i class="' + icon.id + ' me-2"></i>' + icon.text + '</span>');
        },
        templateSelection: function(icon) {
            if (!icon.id) return icon.text;
            return $('<span><i class="' + icon.id + ' me-2"></i>' + icon.text + '</span>');
        }
    });

    // Update icon preview when selection changes
    $iconSelect.on('change', function() {
        const iconClass = $(this).val();
        const $preview = $('#iconPreview');
        
        if (iconClass) {
            $preview.html(`<i class="${iconClass} fa-2x"></i> <span class="ms-2">${iconClass}</span>`);
        } else {
            $preview.html('<div class="text-muted">No icon selected</div>');
        }
    });

    // Initialize preview for edit modal
    function updateIconPreview(iconClass) {
        const $preview = $('#iconPreview');
        if (iconClass) {
            $preview.html(`<i class="${iconClass} fa-2x"></i> <span class="ms-2">${iconClass}</span>`);
        } else {
            $preview.html('<div class="text-muted">No icon selected</div>');
        }
    }

    // Preview icon live
    $('#icon').on('input', function() {
        const val = $(this).val();
        if(val) {
            $('#iconPreview').html(`<i class="${val} fa-2x"></i>`);
        } else {
            $('#iconPreview').html('<div class="text-muted">No icon</div>');
        }
    });

    // DataTable
    const table = $('#servicesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("admin.services.index") }}',
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'icon_img', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { 
                data: 'description', 
                name: 'description',
                render: data => data ? data.substring(0, 70) + (data.length > 70 ? '...' : '') : ''
            },
            { data: 'is_active', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'asc']],
    });

    // Reset form when modal is closed
    serviceModal._element.addEventListener('hidden.bs.modal', function () {
        document.getElementById('serviceForm').reset();
        $('#formMethod').val('POST');
        $('#serviceId').val('');
        $iconSelect.val(null).trigger('change');
        updateIconPreview('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    });

    // Add Service
    $('#addServiceBtn').click(() => {
        $('#serviceForm')[0].reset();
        $('#formMethod').val('POST');
        $('#serviceId').val('');
        $('#serviceModalLabel').text('Add New Service');
        $('#iconPreview').html('<div class="text-muted">No icon</div>');
        serviceModal.show();
    });

    // Edit Service
    $(document).on('click', '.edit-service', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalBtn = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>');
        
        // Clear previous errors and reset form
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        $.ajax({
            url: `/admin/services/${id}/edit`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const service = response.data;
                    $('#serviceModalLabel').text('Edit Service');
                    $('#formMethod').val('PUT');
                    $('#serviceId').val(service.id);
                    $('#title').val(service.title);
                    $('#description').val(service.description);
                    $('#is_active').prop('checked', service.is_active);
                    
                    // Set the icon and update preview
                    $iconSelect.val(service.icon).trigger('change');
                    updateIconPreview(service.icon);
                    
                    serviceModal.show();
                } else {
                    toastr.error(response.message || 'Failed to load service data');
                }
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'An error occurred');
            },
            complete: function() {
                $btn.html(originalBtn);
            }
        });
    });

    // View Service
    $(document).on('click', '.view-service', function() {
        const id = $(this).data('id');
        const $btn = $(this);
        const originalBtn = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: `/admin/services/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const service = response.data;
                    const html = `
                        <p><strong>Title:</strong> ${service.title}</p>
                        <p><strong>Description:</strong> ${service.description || 'N/A'}</p>
                        <p><strong>Icon:</strong> ${service.icon ? `<i class="${service.icon} fa-2x"></i>` : 'No icon'}</p>
                        <p><strong>Status:</strong> <span class="badge ${service.is_active ? 'bg-success' : 'bg-secondary'}">${service.is_active ? 'Active' : 'Inactive'}</span></p>
                    `;
                    $('#viewServiceContent').html(html);
                    viewModal.show();
                } else {
                    toastr.error(response.message || 'Failed to load service details');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                toastr.error('Error loading service details');
            },
            complete: function() {
                $btn.html(originalBtn);
            }
        });
    });

    // Save Service
    $('#serviceForm').submit(function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnText = $submitBtn.html();
        const method = $('#formMethod').val();
        const id = $('#serviceId').val();
        let url = '{{ route("admin.services.store") }}';
        
        if (method === 'PUT' && id) {
            url = `/admin/services/${id}`;
        }
        
        const formData = {
            _token: '{{ csrf_token() }}',
            _method: method,
            title: $('#title').val(),
            description: $('#description').val(),
            icon: $('#icon').val(),
            is_active: $('#is_active').is(':checked') ? 1 : 0
        };
        
        // Show loading state
        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Service saved successfully');
                    serviceModal.hide();
                    table.ajax.reload(null, false);
                    
                    // Reset form for next use
                    if (method === 'POST') {
                        $form[0].reset();
                        $('#icon').val('').trigger('change');
                        $('#iconPreview').html('<div class="text-muted">No icon</div>');
                    }
                } else {
                    toastr.error(response.message || 'Failed to save service');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    const errors = xhr.responseJSON.errors;
                    for (const [field, messages] of Object.entries(errors)) {
                        const input = $(`#${field}`);
                        input.addClass('is-invalid');
                        input.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    }
                    toastr.error('Please fix the errors in the form');
                } else {
                    console.error('Error:', xhr);
                    toastr.error(xhr.responseJSON?.message || 'An error occurred while saving');
                }
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    // Delete Service
    $(document).on('click', '.delete-service', function() {
        deleteId = $(this).data('id');
        deleteModal.show();
    });
    
    $('#confirmDelete').click(function() {
        if (!deleteId) return;
        
        const $btn = $(this);
        const originalBtnText = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...');
        
        $.ajax({
            url: `/admin/services/${deleteId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'DELETE'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Service deleted successfully');
                    deleteModal.hide();
                    table.ajax.reload(null, false);
                } else {
                    toastr.error(response.message || 'Failed to delete service');
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                toastr.error(xhr.responseJSON?.message || 'An error occurred while deleting');
            },
            complete: function() {
                $btn.prop('disabled', false).html(originalBtnText);
                deleteId = null;
            }
        });
    });
});
</script>
@endpush
