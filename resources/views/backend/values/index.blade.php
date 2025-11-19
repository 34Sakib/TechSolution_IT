@extends('backend.layouts.master')

@section('title', 'Manage Values')

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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

    .swal2-popup {
        font-size: 1rem;
    }

    .swal2-title {
        font-weight: 600;
        font-size: 1.2rem;
    }

    .swal2-html-container {
        font-size: 0.95rem;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Core Values</h4>
            <button type="button" class="btn btn-primary" id="addValueBtn">
                <i class="fas fa-plus"></i> Add New Value
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="valuesTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Icon</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTable will load data here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="valueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="valueForm">
                @csrf
                <input type="hidden" id="value_id" name="id">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="valueModalLabel">Add New Value</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Icon *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="icon" name="icon" required>
                            <button class="btn btn-outline-secondary" type="button" id="iconPickerBtn">
                                <i class="fas fa-icons"></i> Pick Icon
                            </button>
                        </div>
                        <div class="mt-2 text-center" id="iconPreview">
                            <div class="text-muted">No icon selected</div>
                        </div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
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

<!-- View Modal -->
<div class="modal fade" id="viewValueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Value Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="view_icon" class="mb-3"></div>
                <h4 id="view_title" class="mb-3"></h4>
                <p id="view_description" class="text-muted"></p>
                <div>
                    Status: 
                    <span id="view_status" class="badge"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Required DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {
    const valueModal = new bootstrap.Modal(document.getElementById('valueModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewValueModal'));

    // Initialize DataTable
    const table = $('#valuesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.values.index') }}",
        columns: [
            {data: 'DT_RowIndex', orderable: false, searchable: false},
            {
                data: 'icon',
                orderable: false,
                searchable: false,
                render: function(data) { 
                    return data ? `<i class="${data} fa-2x"></i>` : '<span class="text-muted">No icon</span>'; 
                }
            },
            {data: 'title', name: 'title'},
            {
                data: 'is_active',
                render: function(data) {
                    return data 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: 'action', 
                orderable: false, 
                searchable: false,
                className: 'text-center'
            }
        ]
    });

    // Add new value button
    $('#addValueBtn').click(function () {
        $('#valueForm')[0].reset();
        $('#value_id').val('');
        $('#iconPreview').html('<div class="text-muted">No icon selected</div>');
        $('#valueModalLabel').text('Add New Value');
        valueModal.show();
    });

// Edit button click handler
$('body').on('click', '.edit-btn', function() {
    const id = $(this).data('id');
    const editUrl = "{{ url('admin/values') }}/" + id + "/edit";
    
    $.get(editUrl)
        .done(function(data) {
            $('#valueModalLabel').text('Edit Value');
            $('#value_id').val(data.id);
            $('#title').val(data.title);
            $('#description').val(data.description);
            $('#icon').val(data.icon).trigger('input');
            $('#is_active').prop('checked', data.is_active);
            valueModal.show();
        })
        .fail(function(xhr) {
            console.error('Error:', xhr.responseText);
            toastr.error('Failed to load value data');
        });
});

    // View button click handler
    $('body').on('click', '.view-btn', function() {
        const id = $(this).data('id');
        const viewUrl = "{{ route('admin.values.index') }}/" + id;
        
        $.get(viewUrl)
            .done(function(data) {
                $('#view_icon').attr('class', data.icon + ' fa-3x mb-3');
                $('#view_title').text(data.title);
                $('#view_description').text(data.description || 'No description provided.');
                $('#view_status')
                    .text(data.is_active ? 'Active' : 'Inactive')
                    .removeClass('bg-success bg-danger')
                    .addClass(data.is_active ? 'bg-success' : 'bg-danger');
                viewModal.show();
            })
            .fail(function() {
                toastr.error('Failed to load value details');
            });
    });

    // Delete button click handler
    $('body').on('click', '.delete-btn', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const deleteUrl = "{{ route('admin.values.index') }}/" + id;

        Swal.fire({
            title: 'Delete this value?',
            text: 'This action cannot be undone.',
            icon: false,
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            customClass: {
                popup: 'swal2-sm',
                confirmButton: 'btn btn-sm btn-danger',
                cancelButton: 'btn btn-sm btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        table.ajax.reload();
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.success || 'Value deleted successfully',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Failed to delete value',
                            icon: 'error',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    });

    // Form submission
    $('#valueForm').submit(function(e) {
        e.preventDefault();
        const id = $('#value_id').val();
        const url = id ? "{{ route('admin.values.index') }}/" + id : "{{ route('admin.values.store') }}";
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function(response) {
                valueModal.hide();
                table.ajax.reload();
                toastr.success(response.success || 'Operation completed successfully');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    $.each(errors, function(key, value) {
                        toastr.error(value[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || 'An error occurred. Please try again.');
                }
            }
        });
    });

    // Icon input change handler
    $('#icon').on('input', function() {
        const val = $(this).val();
        if (val) {
            $('#iconPreview').html(`<i class="${val} fa-2x"></i>`);
        } else {
            $('#iconPreview').html('<div class="text-muted">No icon selected</div>');
        }
    });

    // Icon picker button (placeholder)
    $('#iconPickerBtn').click(function() {
        // Implement icon picker functionality here if needed
        toastr.info('Icon picker will be implemented here');
    });
});
</script>
@endpush