$(function () {
    const valueModal = new bootstrap.Modal(document.getElementById('valueModal'));
    const viewModal = new bootstrap.Modal(document.getElementById('viewValueModal'));

    // Initialize DataTable
    const table = $('#valuesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/admin/values',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {
                data: 'icon',
                name: 'icon',
                orderable: false,
                searchable: false,
                render: function(data) { 
                    return data ? `<i class="${data} fa-2x"></i>` : '<span class="text-muted">No icon</span>'; 
                }
            },
            {data: 'title', name: 'title'},
            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return row.is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                }
            },
            {
                data: 'action', 
                name: 'action',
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
    const editUrl = '/admin/values/' + id + '/edit';
    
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
        const viewUrl = '/admin/values/' + id;
        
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
        const deleteUrl = '/admin/values/' + id;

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
                        _token: $('meta[name="csrf-token"]').attr('content')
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
        const url = id ? '/admin/values/' + id : '/admin/values';
        const method = id ? 'PUT' : 'POST';
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: url,
            type: method,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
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