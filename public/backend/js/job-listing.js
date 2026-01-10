$(function() {
    let jobModal = new bootstrap.Modal(document.getElementById('jobModal'));
    let deleteJobModal = new bootstrap.Modal(document.getElementById('deleteJobModal'));
    let deleteId = null;

    // Initialize DataTable
    let table = $('#jobTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "/admin/job-listings",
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
                    _token: $('meta[name="csrf-token"]').attr('content'),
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
        
        const formData = $(this).serialize() + '&_token=' + $('meta[name="csrf-token"]').attr('content');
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