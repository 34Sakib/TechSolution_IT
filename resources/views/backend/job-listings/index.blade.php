@extends('backend.layouts.master')

@section('title', 'Job Listings Management')

@push('styles')
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
    .job-card {
        transition: transform 0.3s ease;
    }
    .job-card:hover {
        transform: translateY(-5px);
    }
    .job-meta-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    .job-meta-icon.primary {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }
    .skill-tag {
        display: inline-block;
        background-color: #f0f4f8;
        color: #4a5568;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        margin: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="main-content">
    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Job Listings Management</h4>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#jobModal">
                <i class="fas fa-plus"></i> Add Job
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="jobTable" class="table table-bordered table-striped align-middle w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Posted On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Job Modal -->
<div class="modal fade" id="jobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="jobModalLabel">Add Job</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="jobForm" action="{{ route('admin.job-listings.store') }}" method="POST">
                @csrf
                <input type="hidden" id="job_id" name="id">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="job_type" class="form-label">Job Type *</label>
                            <select class="form-select" id="job_type" name="job_type" required>
                                <option value="full-time">Full-time</option>
                                <option value="part-time">Part-time</option>
                                <option value="contract">Contract</option>
                                <option value="internship">Internship</option>
                                <option value="temporary">Temporary</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department *</label>
                            <input type="text" class="form-control" id="department" name="department" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">Location *</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="salary_range" class="form-label">Salary Range *</label>
                            <input type="text" class="form-control" id="salary_range" name="salary_range" placeholder="e.g., $50,000 - $70,000" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="application_deadline" class="form-label">Application Deadline *</label>
                            <input type="date" class="form-control" id="application_deadline" name="application_deadline" required>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="requirements" class="form-label">Requirements *</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="3" required></textarea>
                            <small class="text-muted">Enter each requirement on a new line</small>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="responsibilities" class="form-label">Responsibilities</label>
                            <textarea class="form-control" id="responsibilities" name="responsibilities" rows="3"></textarea>
                            <small class="text-muted">Enter each responsibility on a new line</small>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="benefits" class="form-label">Benefits</label>
                            <textarea class="form-control" id="benefits" name="benefits" rows="3"></textarea>
                            <small class="text-muted">Enter each benefit on a new line</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_remote" name="is_remote" value="1">
                                <label class="form-check-label" for="is_remote">Remote Position</label>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteJobModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this job listing? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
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
$(function() {
    let jobModal = new bootstrap.Modal(document.getElementById('jobModal'));
    let deleteJobModal = new bootstrap.Modal(document.getElementById('deleteJobModal'));
    let deleteId = null;

    // Initialize DataTable
    let table = $('#jobTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.job-listings.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'title', name: 'title'},
            {data: 'department', name: 'department'},
            {data: 'location', name: 'location'},
            {data: 'job_type', name: 'job_type'},
            {
                data: 'is_active', 
                name: 'is_active',
                render: function(data, type, row) {
                    return data 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: 'created_at',
                name: 'created_at',
                render: function(data) {
                    return new Date(data).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                }
            },
            {
                data: 'id',
                name: 'action',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return `
                        <div class="d-flex gap-2">
                            <button type="button" data-id="${data}" class="btn btn-sm btn-info viewBtn" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" data-id="${data}" class="btn btn-sm btn-primary editBtn" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" data-id="${data}" class="btn btn-sm btn-danger deleteBtn" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });

    // Reset form when modal is hidden
    $('#jobModal').on('hidden.bs.modal', function() {
        $('#jobForm')[0].reset();
        $('#job_id').val('');
        $('input[name="_method"]').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('#jobForm input, #jobForm textarea, #jobForm select').prop('disabled', false);
        $('#jobForm button[type="submit"]').show();
        $('#jobModalLabel').text('Add Job');
    });

    // View button click
    $(document).on('click', '.viewBtn', function() {
        let id = $(this).data('id');
        $.get(`/admin/job-listings/${id}`, function(data) {
            // Populate form
            Object.keys(data).forEach(key => {
                const $field = $(`#${key}`);
                if ($field.is(':checkbox')) {
                    $field.prop('checked', data[key]);
                } else if ($field.length) {
                    $field.val(data[key]);
                }
            });
            
            // Make form fields read-only
            $('#jobForm input, #jobForm textarea, #jobForm select').prop('disabled', true);
            
            // Hide submit button for view mode
            $('#jobForm button[type="submit"]').hide();
            
            // Update modal title
            $('#jobModalLabel').text('View Job');
            
            // Show the modal
            jobModal.show();
        });
    });

    // Edit button click
    $(document).on('click', '.editBtn', function() {
        let id = $(this).data('id');
        $.get(`/admin/job-listings/${id}/edit`, function(data) {
            // Populate form
            Object.keys(data).forEach(key => {
                const $field = $(`#${key}`);
                if ($field.is(':checkbox')) {
                    $field.prop('checked', data[key]);
                } else if ($field.length) {
                    $field.val(data[key]);
                }
            });
            
            // Make form fields editable
            $('#jobForm input, #jobForm textarea, #jobForm select').prop('disabled', false);
            
            // Show submit button for edit mode
            $('#jobForm button[type="submit"]').show();
            
            // Update form action and method
            $('#jobForm').attr('action', `/admin/job-listings/${id}`);
            $('input[name="_method"]').remove();
            $('#jobForm').append('<input type="hidden" name="_method" value="PUT">');
            
            // Update modal title
            $('#jobModalLabel').text('Edit Job');
            
            // Show the modal
            jobModal.show();
        });
    });

    // Delete button click
    $(document).on('click', '.deleteBtn', function() {
        deleteId = $(this).data('id');
        deleteJobModal.show();
    });

    // Confirm delete
    $('#confirmDeleteBtn').click(function() {
        if (deleteId) {
            $.ajax({
                url: `/admin/job-listings/${deleteId}`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    toastr.success(response.success);
                    table.ajax.reload();
                    deleteJobModal.hide();
                },
                error: function(xhr) {
                    console.error('Error deleting job listing:', xhr.responseText);
                    toastr.error('Failed to delete job listing.');
                }
            });
        }
    });

    // Form submission
    $('#jobForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        const url = $(this).attr('action');
        const method = $('input[name="_method"]').val() ? 'PUT' : 'POST';
        
        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function(response) {
                jobModal.hide();
                table.ajax.reload();
                toastr.success(response.success);
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').remove();
                
                for (const field in errors) {
                    const input = $(`#${field}`);
                    input.addClass('is-invalid');
                    input.after(`<div class="invalid-feedback">${errors[field][0]}</div>`);
                }
            }
        });
    });
});
</script>
@endpush
